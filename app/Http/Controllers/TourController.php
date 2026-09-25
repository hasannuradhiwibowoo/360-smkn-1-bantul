<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\DijkstraService;

class TourController extends Controller
{
    protected $dijkstraService;

    public function __construct(DijkstraService $dijkstraService)
    {
        $this->dijkstraService = $dijkstraService;
    }

    public function index()
    {
        $locationsPath = storage_path('app/data/locations.json');
        $locations = File::exists($locationsPath) ? json_decode(File::get($locationsPath), true) : [];

        return view('tour', compact('locations'));
    }

    public function getRoute(Request $request)
    {
        $request->validate([
            'current_coords' => 'required|array',
            'target_node_id' => 'required|string',
        ]);

        $graph = json_decode(File::get(storage_path('app/data/graph.json')), true);
        $locations = json_decode(File::get(storage_path('app/data/locations.json')), true);

        $startNode = $this->getNearestNode($request->input('current_coords'), $locations);
        $endNode = $request->input('target_node_id');

        $result = $this->dijkstraService->findShortestPath($graph, $startNode, $endNode);

        $pathCoordinates = array_map(function ($nodeId) use ($locations) {
            $loc = collect($locations)->firstWhere('nodeId', $nodeId);
            return $loc ? $loc['coords'] : [0, 0];
        }, $result['path']);

        return response()->json([
            'path_coordinates' => $pathCoordinates,
            'distance' => $result['distance']
        ]);
    }

    private function getNearestNode(array $coords, array $locations): string
    {
        $nearest = '';
        $minDist = INF;

        foreach ($locations as $loc) {
            if (isset($loc['coords'])) {
                $dy = $coords[0] - $loc['coords'][0];
                $dx = $coords[1] - $loc['coords'][1];
                $dist = sqrt($dy * $dy + $dx * $dx);
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $nearest = $loc['nodeId'];
                }
            }
        }
        return $nearest;
    }
}