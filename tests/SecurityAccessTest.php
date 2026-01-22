<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityAccessTest extends WebTestCase
{
    public function testAccessNewReservation(): void
    {
        $client = static::createClient();
        $client->request('GET', '/reservation/new');

        $this->assertResponseRedirects('/login');
    }
    
    public function testAccessNewTrajet(): void
    {
        $client = static::createClient();
        $client->request('GET', '/trajet/new');

        $this->assertResponseRedirects('/login');
        //test dev
    }
        
    // public function testAccessNewTrajet(): void
    // {
    //     $client = static::createClient();
    //     $client->request('GET', '/trajet/new');

    //     $this->assertResponseRedirects('/login');
    // }
}
