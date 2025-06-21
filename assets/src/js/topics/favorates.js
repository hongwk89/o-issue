import { fetch } from '@src/js/common/fetcher';

export async function toggleFavorite(data) {
    const config = {
        url: '/favorites',
        method: 'post',
        data,
    };
    return await fetch(config)
        .then((res) => {
            return res.data;
        })
        .catch((error) => {
            alert(error.response.data.message);
            throw new Error(error.response.data.message);
        });
}
