<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use ScoreWiz\FootballDataSdk\Model\Area;
use ScoreWiz\FootballDataSdk\Model\ListAreasResponse;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class AreaEndpointsTest extends ApiTestCase
{
    public function testListAreas(): void
    {
        $response = $this->clientReturning('areas.json')->listAreas();

        $this->assertRequested('https://api.football-data.org/v4/areas');
        self::assertInstanceOf(ListAreasResponse::class, $response);
        self::assertSame(272, $response->count);
        self::assertCount(3, $response->areas);

        $afghanistan = $response->areas[0];
        self::assertInstanceOf(Area::class, $afghanistan);
        self::assertSame(2000, $afghanistan->id);
        self::assertSame('AFG', $afghanistan->countryCode);
        self::assertNull($afghanistan->flag);
        self::assertSame(2014, $afghanistan->parentAreaId);
        self::assertSame('Asia', $afghanistan->parentArea);

        self::assertSame('https://crests.football-data.org/algeria.svg', $response->areas[2]->flag);
    }

    public function testGetArea(): void
    {
        $area = $this->clientReturning('area.json')->getArea(2000);

        $this->assertRequested('https://api.football-data.org/v4/areas/2000');
        self::assertInstanceOf(Area::class, $area);
        self::assertSame('Afghanistan', $area->name);
        self::assertSame('AFG', $area->code);
        self::assertNull($area->flag);
        self::assertSame([], $area->childAreas);
    }
}
