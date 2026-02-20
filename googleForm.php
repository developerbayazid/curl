<?php

$data = [
    [
        'fname' => 'John',
        'lname' => 'Doe',
        'email' => 'john@gmail.com',
        'phone' => time(),
        'address' => 'Dhaka 1212'
    ],
    [
        'fname' => 'Sarah',
        'lname' => 'Smith',
        'email' => 'sarah.smith@gmail.com',
        'phone' => time() + 1,
        'address' => 'Chattogram 4000'
    ],
    [
        'fname' => 'Michael',
        'lname' => 'Johnson',
        'email' => 'michael.j@gmail.com',
        'phone' => time() + 2,
        'address' => 'Khulna 9100'
    ],
    [
        'fname' => 'Emily',
        'lname' => 'Brown',
        'email' => 'emily.brown@gmail.com',
        'phone' => time() + 3,
        'address' => 'Rajshahi 6000'
    ],
    [
        'fname' => 'David',
        'lname' => 'Wilson',
        'email' => 'david.w@gmail.com',
        'phone' => time() + 4,
        'address' => 'Sylhet 3100'
    ],
    [
        'fname' => 'Jessica',
        'lname' => 'Taylor',
        'email' => 'jessica.t@gmail.com',
        'phone' => time() + 5,
        'address' => 'Barishal 8200'
    ],
    [
        'fname' => 'Daniel',
        'lname' => 'Anderson',
        'email' => 'daniel.a@gmail.com',
        'phone' => time() + 6,
        'address' => 'Rangpur 5400'
    ],
    [
        'fname' => 'Olivia',
        'lname' => 'Thomas',
        'email' => 'olivia.t@gmail.com',
        'phone' => time() + 7,
        'address' => 'Mymensingh 2200'
    ],
    [
        'fname' => 'James',
        'lname' => 'Martinez',
        'email' => 'james.m@gmail.com',
        'phone' => time() + 8,
        'address' => 'Cumilla 3500'
    ],
    [
        'fname' => 'Sophia',
        'lname' => 'Lee',
        'email' => 'sophia.lee@gmail.com',
        'phone' => time() + 9,
        'address' => 'Gazipur 1700'
    ],
    [
        'fname' => 'বায়েজিদ',
        'lname' => 'হাসান',
        'email' => 'sophia.lee@gmail.com',
        'phone' => time() + 9,
        'address' => 'Gazipur 1700'
    ]
];

foreach ($data as $entry) {
    $ch = curl_init("https://docs.google.com/forms/u/0/d/e/1FAIpQLSeNtzcmpl3NcH0g160TyWVdsBo6y7AUraoas5m11cYbMuUrzQ/formResponse");

    $entry['fname'] = urlencode($entry['fname']);
    $entry['lname'] = urlencode($entry['lname']);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, "entry.2005620554={$entry['fname']}+{$entry['lname']}&entry.1045781291={$entry['email']}&entry.1166974658={$entry['phone']}&entry.1065046570={$entry['address']}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($ch);

    if (curl_error($ch)) {
        echo curl_error($ch);
    } else {
        echo $result;
    }
}