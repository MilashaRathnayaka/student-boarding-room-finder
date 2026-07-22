<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Contact;

class ContactModelTest extends TestCase
{
    public function test_contact_has_correct_fillable_fields()
    {
        $contact = new Contact();

        $this->assertEquals([
            'name',
            'email',
            'user_type',
            'subject',
            'message',
        ], $contact->getFillable());
    }
}