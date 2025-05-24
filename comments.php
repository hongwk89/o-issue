<?php
    $data = [
        "type" => 'four',
        "color" => ['#6dcc4a','#ffe500','#00D656','#54c2ff'],
        "rank" => [
            'pig',
            'dog',
            'human',
            'farmer',
            '3',
            '2',
            '1'
        ],
        "user" => [
            "answer_type" => 2,
            "color" => "#6dcc4a",
            "rank" => 4,
            "name" => "홍원기"
        ],
        "data" => [
            [
                "answer_type" => 0,
                "color" => "#3535ff",
                "user" => [
                    "rank" => 1,
                    "name" => "카리나"
                ],
                "text" => "aaaaaaaa",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 1,
                "color" => "#ffe500",
                "user" => [
                    "rank" => 1,
                    "name" => "윈터"
                ],
                "text" => "ㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠㅠ",
                "oi" => 2323,
                "like" => 1
            ],
            [
                "answer_type" => 2,
                "color" => "#00D656",
                "user" => [
                    "rank" => 2,
                    "name" => "장원영"
                ],
                "text" => "bbbbbbbbbbbb",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 3,
                "color" => "#54c2ff",
                "user" => [
                    "rank" => 3,
                    "name" => "안유진"
                ],
                "text" => "ccccccccccccccccccccccc",
                "oi" => 2323,
                "like" => 1
            ],
            [
                "answer_type" => 1,
                "color" => "#ff5e8e",
                "user" => [
                    "rank" => 4,
                    "name" => "강해린"
                ],
                "text" => "ddddddddddddddddddddddddddddd",
                "oi" => 2323,
                "like" => 0
            ],
            [
                "answer_type" => 2,
                "color" => "#6dcc4a",
                "user" => [
                    "rank" => 4,
                    "name" => "팜하니"
                ],
                "text" => "ㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷㄷ",
                "oi" => 2323,
                "like" => 1
            ]
        ]
    ];

    header('Content-Type: application/json');
    echo json_encode($data);
?>

