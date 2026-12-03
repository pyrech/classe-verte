<?php

namespace App\Tests;

use App\EstCeQueCEst;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class DefaultControllerTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', "Est-ce que c'est bientôt la classe verte ?");
        // The CSP of the production only allows scripts and stylesheets served by the application
        $this->assertSelectorExists('link[rel="stylesheet"][href^="/style.css?v="]');
        $this->assertSelectorNotExists('style');
        $this->assertSelectorExists('script[src^="/script.js?v="]');
        $this->assertSelectorNotExists('script:not([src])');
    }

    public function testCounterBeforeTheClasseVerte(): void
    {
        $client = static::createClient();
        $estCeQueCEst = new EstCeQueCEst('+10 days', '+14 days');
        static::getContainer()->set(EstCeQueCEst::class, $estCeQueCEst);
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        // public/script.js reads the start of the classe verte from this attribute
        $this->assertSelectorExists(\sprintf('.counter[data-start="%d"]', $estCeQueCEst->getStart()->getTimestamp()));
    }

    public function testApiBeforeTheClasseVerte(): void
    {
        $client = static::createClient();
        $estCeQueCEst = new EstCeQueCEst('+10 days', '+14 days');
        static::getContainer()->set(EstCeQueCEst::class, $estCeQueCEst);
        $client->request('GET', '/api');

        $this->assertResponseIsSuccessful();
        self::assertSame([
            'start' => $estCeQueCEst->getStart()->format(\DATE_ATOM),
            'subtitle' => 'C\'est dans moins de 2 semaines 🎉',
            'title' => 'Oui !',
        ], json_decode((string) $client->getResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR));
    }

    public function testApiOnceTheClasseVerteHasBegun(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api');

        $this->assertResponseIsSuccessful();
        self::assertNull(json_decode((string) $client->getResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR)['start']);
    }
}
