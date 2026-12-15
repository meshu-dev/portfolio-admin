<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Storage;

abstract class FeatureTestCase extends TestCase
{
    use RefreshDatabase;

    public $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // Keeps tests off the real storage (S3 on a dev machine), whichever disk is the default
        Storage::fake();
    }
}
