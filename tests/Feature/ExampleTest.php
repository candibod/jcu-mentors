<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testSamplePagesRender(): void
    {
        $this->get('/my-profile/login')->assertOk();
        $this->get('/my-profile/sign-up')->assertOk();
        $this->get('/my-profile')->assertOk();
        $this->get('/my-mentee')->assertOk();
    }
}
