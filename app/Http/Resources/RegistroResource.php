<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistroResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'input1' => $this->input1,
            'input2' => $this->input2,
            'provincia' => [
                'id' => $this->provincia->id,
                'name' => $this->provincia->name,
            ],
            'distrito' => [
                'id' => $this->distrito->id,
                'name' => $this->distrito->name,
            ],
            'region' => [
                'id' => $this->region->id,
                'name' => $this->region->name,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Customize the outgoing response for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Http\Response  $response
     * @return void
     */
    public function withResponse($request, $response)
    {
        $response->setData([
            'success' => true,
            'data' => $response->getData(true)['data'] ?? $response->getData(true),
            'message' => 'Operación exitosa'
        ]);
    }
}
