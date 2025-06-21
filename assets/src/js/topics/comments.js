// 전역 변수로 페이지네이션 상태 관리
let currentPage = 1;
let isLoading = false;
let hasMoreData = true;

export async function getComments(isLoadMore = false) {
    // 로딩 중이거나 더 이상 데이터가 없으면 중단
    if (isLoading || (!isLoadMore && !hasMoreData)) {
        return;
    }

    // 첫 번째 로드인 경우 상태 초기화
    if (!isLoadMore) {
        currentPage = 1;
        hasMoreData = true;
    }

    // 이미 로딩 중이면 중단
    if (isLoading) {
        return;
    }

    isLoading = true;

    // 페이지네이션 파라미터 추가
    const requestData = {
        page: currentPage,
        limit: 10 // 한 번에 10개씩 로드
    };

    $.ajax({
        url: '/comments.php',
        method: 'get',
        data: requestData,
        success: function (response) {
            const $list = $('#commentList');

            // 첫 번째 로드인 경우 기존 목록 비우기
            if (!isLoadMore) {
                $list.empty();
            }

            // 데이터가 없으면 중단
            if (!response.data || response.data.length === 0) {
                hasMoreData = false;
                isLoading = false;
                return;
            }

            // 댓글 목록 렌더링
            response.data.forEach((val) => {
                const li = `
                    <li data-type="${val['answer_type']}">
                        <div class="user">
                            <span class="rank" style="background:${
                                val['color']
                            }">
                                <img src="/assets/dist/images/${
                                    response['rank'][val['user']['rank'] - 1]
                                }.png" alt=""/>
                            </span>
                            <span class="name">
                                ${val['user']['name']}
                            </span>
                        </div>
                        <div class="text">
                            <p>
                                ${val['text']}
                            </p>
                            <div class="oi">
                                <span class="count">${val['oi']} oi</span>
                                <button type="button" class="like ${
                                    val['like'] == 1 ? 'on' : ''
                                }"></button>
                            </div>
                        </div>
                    </li>
                `;
                $list.append(li);
            });

            // 페이지네이션 정보 업데이트
            if (response.pagination) {
                hasMoreData = response.pagination.hasNextPage;
                currentPage = response.pagination.currentPage + 1;
            }

            // 첫 번째 로드인 경우에만 사용자 선택 상태 적용
            if (!isLoadMore) {
                const answer_type = response.user.answer_type;
                $('#reply .reply_area ul li').each(function (idx, el) {
                    if ($(el).data('type') == answer_type) {
                        $(el).addClass('right');
                    }
                });
            }

            isLoading = false;
        },
        error: function (xhr, status, error) {
            alert('댓글 데이터를 불러오는 데 실패했습니다.');
            isLoading = false;
        }
    });
}

// 무한 스크롤 이벤트 리스너 설정
export function initInfiniteScroll() {
    // 기존 스크롤 이벤트 제거
    $(window).off('scroll.infiniteScroll');

    // 댓글창 내부 스크롤과 전체 페이지 스크롤 모두 감지
    $(window).on('scroll.infiniteScroll', function () {
        checkScrollPosition();
    });

    // 댓글창 내부 스크롤도 감지
    $('#reply .reply_area .scroll_area').on(
        'scroll.infiniteScroll',
        function () {
            checkScrollPosition();
        }
    );
}

// 스크롤 위치 확인 함수
function checkScrollPosition() {
    // 댓글창이 열려있는지 확인
    if ($('#reply').hasClass('on')) {
        // 댓글창 내부 스크롤 확인
        const $scrollArea = $('#reply .reply_area .scroll_area');
        const scrollTop = $scrollArea.scrollTop();
        const scrollHeight = $scrollArea[0].scrollHeight;
        const clientHeight = $scrollArea.height();

        if (scrollTop + clientHeight >= scrollHeight - 50) {
            if (hasMoreData && !isLoading) {
                getComments(true);
            }
        }
    } else {
        // 전체 페이지 스크롤 확인
        if (
            $(window).scrollTop() + $(window).height() >=
            $(document).height() - 100
        ) {
            if (hasMoreData && !isLoading) {
                getComments(true);
            }
        }
    }
}

// 무한 스크롤 초기화 함수 (페이지 로드 시 호출)
export function setupComments() {
    initInfiniteScroll();

    // 초기 댓글 로드
    getComments();
}
