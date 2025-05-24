export async function getComments(filter) {
    $.ajax({
        url: '/comments.php',
        method: 'get',
        data: filter,
        success: function (response) {
            const $list = $('#commentList');
            $list.empty(); // 기존 목록 비우기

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

            const answer_type = response.user.answer_type; // 내가 선택한 번호
            $('#reply .reply_area ul li').each(function (idx, el) {
                if ($(el).data('type') == answer_type) {
                    $(el).addClass('right');
                }
            });
        },
        error: function () {
            alert('댓글 데이터를 불러오는 데 실패했습니다.');
            reject();
        }
    });
}
