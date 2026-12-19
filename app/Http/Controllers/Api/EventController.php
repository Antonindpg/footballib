<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Http\Resources\EventResource;
use Exception;
use App\Models\Matchday;
use App\Models\Team;
use App\Models\Referee;
use App\Models\Player;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Mostra tots els events
        // Carregam 'role', 'homeTeam', 'awayTeam', 'comments' i les 'images' dins de cada comentari
        $users = Event::with(['homeTeam', 'awayTeam', 'comments.images'])->get();
        return EventResource::collection($users)->additional(['meta' => 'Events mostrat correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show($value)
    {
        //Si el value esun número, cercam per 'id' de l'event
        if (is_numeric($value)) {
            $event = Event::with(['homeTeam', 'awayTeam', 'comments.images'])->findOrFail($value);
            return (new EventResource($event))->additional(['meta' => 'Esdeveniment trobat correctament']);
        }

        // Si el value no es un número, cercam per 'homeTeam' o 'awayTeam' name
        $events = Event::with(['homeTeam', 'awayTeam', 'comments.images'])
            ->whereHas('homeTeam', function ($query) use ($value) {
                $query->where('name', 'like', '%' . $value . '%');
            })
            ->orWhereHas('awayTeam', function ($query) use ($value) {
                $query->where('name', 'like', '%' . $value . '%');
            })
            ->get();

        // Si no coincidex amb cap equip:
        if ($events->isEmpty()) {
            return response()->json([
                'message' => 'No s\'han trobat esdeveniments per a aquest equip'
            ], 404);
        }

        return EventResource::collection($events)->additional(['meta' => 'Events trobats correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // L'iniciam com a transacció per que es completi tot o no es completi res
            DB::beginTransaction();

            // Cream el matchday
            $matchday = Matchday::create([
                'day_of_reference' => $request->reference,
            ]);

            //Cream els events
            foreach ($request->events as $eventData) {
                // Cercam els equips per nom
                $teamHome = Team::where('name', $eventData['team_name_home'])->firstOrFail();
                $teamAway = Team::where('name', $eventData['team_name_away'])->firstOrFail();

                // Cream l'event
                $event = Event::create([
                    'day'          => $eventData['day'],
                    'hour'         => $eventData['hour'],
                    'goals_home'   => $eventData['goals_home'],
                    'goals_away'   => $eventData['goals_away'],
                    'matchday_id'  => $matchday->id,
                    'team_id_home' => $teamHome->id,
                    'team_id_away' => $teamAway->id,
                ]);

                //Afegim els arbitres a l'event
                $referee = Referee::where('shirt_number', $eventData['referee'])->firstOrFail();
                $event->referees()->attach($referee->id);

                //Afegim els jugadors a l'event
                $playersHome = Player::where('team_id', $teamHome->id)->pluck('id')->toArray();
                $playersAway = Player::where('team_id', $teamAway->id)->pluck('id')->toArray();
                $allPlayers  = array_merge($playersHome, $playersAway); //Unim els arrays amb els iddels jugadors

                if (!empty($allPlayers)) {
                    $event->players()->attach($allPlayers);
                }
            }

            // Commit de la transacció
            DB::commit();

            // Carregam les relacions per mostrarles a la resposta
            $matchday->load(['events.homeTeam', 'events.awayTeam', 'events.referees', 'events.players']);

            return response()->json([
                'data' => $matchday,
                'meta' => 'Matchdays i Events creats correctament'
            ], 201);
        } catch (Exception $e) {
            DB::rollBack(); // Si hi ha un error, desfem la transacció
            return response()->json([
                'message'       => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }
}
