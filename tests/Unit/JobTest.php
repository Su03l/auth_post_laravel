<?php

use App\Models\Employer;
use App\Models\Job;

it(' belong to an employer', function () {
//    expect(true)->toBeFalse();

    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id,
    ]);
//action
    expect($job->employer->is($employer))->toBeTrue();

});

it('can have tags', function () {
    $job = Job::factory()->create();
    $job->tag('Frontend');

    expect($job->tags)->toHaveCount(1);
});
