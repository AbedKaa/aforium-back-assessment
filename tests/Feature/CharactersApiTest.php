<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CharactersApiTest extends TestCase
{
    public function testList(): void
    {
        Http::fake([
            'rickandmortyapi.com/api/character*' => Http::response([
                'info' => [
                    'count' => 2,
                    'pages' => 1,
                    'next' => null,
                    'prev' => null,
                ],
                'results' => [
                    [
                        'id' => 1,
                        'name' => 'Rick Sanchez',
                        'status' => 'Alive',
                        'species' => 'Human',
                        'image' => 'https://example.com/rick.png',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Morty Smith',
                        'status' => 'Alive',
                        'species' => 'Human',
                        'image' => 'https://example.com/morty.png',
                    ],
                ],
            ]),
        ]);

        $res = $this->getJson('/api/characters?page=1');

        $res->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'status', 'species', 'image'],
                ],
                'meta' => ['page', 'pages', 'count', 'has_next', 'has_prev'],
            ])
            ->assertJson([
                'meta' => [
                    'page' => 1,
                    'pages' => 1,
                    'count' => 2,
                    'has_next' => false,
                    'has_prev' => false,
                ],
            ]);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'rickandmortyapi.com/api/character');
        });
    }

    public function testSearch(): void
    {
        Http::fake([
            'rickandmortyapi.com/api/character*' => Http::response([
                'error' => 'There is nothing here',
            ]),
        ]);

        $res = $this->getJson('/api/characters?name=zzzzzzzzzz');

        $res->assertOk()
            ->assertJson([
                'data' => [],
                'meta' => [
                    'page' => 1,
                    'pages' => 0,
                    'count' => 0,
                    'has_next' => false,
                    'has_prev' => false,
                ],
            ]);
    }

    public function testSearch2(): void
    {
        $res = $this->getJson('/api/character/-1');

        $res->assertStatus(422)
            ->assertJson([
                'error' => [
                    'message' => 'failed',
                    'detail' => 'id must be positive',
                ],
            ]);
    }
}
