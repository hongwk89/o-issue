<?php
    // 페이지네이션 파라미터 받기
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    
    // 필터링 파라미터 받기
    $topicIdx = isset($_GET['topicIdx']) ? (int)$_GET['topicIdx'] : null;
    
    // 페이지 번호와 리미트 유효성 검사
    $page = max(1, $page);
    $limit = max(1, min(50, $limit)); // 최소 1개, 최대 50개
    
    // 전체 데이터 (실제로는 데이터베이스에서 가져올 데이터)
    $allData = [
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
        ],
        // 더 많은 데이터 추가 (테스트용)
        [
            "answer_type" => 0,
            "color" => "#ff6b6b",
            "user" => [
                "rank" => 2,
                "name" => "김민지"
            ],
            "text" => "테스트 댓글 7",
            "oi" => 1500,
            "like" => 2
        ],
        [
            "answer_type" => 1,
            "color" => "#4ecdc4",
            "user" => [
                "rank" => 3,
                "name" => "이하니"
            ],
            "text" => "테스트 댓글 8",
            "oi" => 1200,
            "like" => 0
        ],
        [
            "answer_type" => 2,
            "color" => "#45b7d1",
            "user" => [
                "rank" => 1,
                "name" => "박지민"
            ],
            "text" => "테스트 댓글 9",
            "oi" => 2100,
            "like" => 3
        ],
        [
            "answer_type" => 3,
            "color" => "#96ceb4",
            "user" => [
                "rank" => 4,
                "name" => "최수진"
            ],
            "text" => "테스트 댓글 10",
            "oi" => 800,
            "like" => 1
        ],
        [
            "answer_type" => 0,
            "color" => "#feca57",
            "user" => [
                "rank" => 2,
                "name" => "정다은"
            ],
            "text" => "테스트 댓글 11",
            "oi" => 1800,
            "like" => 0
        ],
        [
            "answer_type" => 1,
            "color" => "#ff9ff3",
            "user" => [
                "rank" => 3,
                "name" => "한소희"
            ],
            "text" => "테스트 댓글 12",
            "oi" => 950,
            "like" => 2
        ]
    ];
    
    // 전체 데이터 개수
    $totalCount = count($allData);
    
    // 페이지네이션 계산
    $offset = ($page - 1) * $limit;
    $totalPages = ceil($totalCount / $limit);
    $hasNextPage = $page < $totalPages;
    
    // 현재 페이지에 해당하는 데이터만 추출
    $currentPageData = array_slice($allData, $offset, $limit);
    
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
        "data" => $currentPageData,
        "pagination" => [
            "currentPage" => $page,
            "totalPages" => $totalPages,
            "totalCount" => $totalCount,
            "limit" => $limit,
            "hasNextPage" => $hasNextPage,
            "hasPrevPage" => $page > 1
        ]
    ];

    header('Content-Type: application/json');
    echo json_encode($data);
?>

