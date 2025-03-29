import axios from 'axios';
import * as _ from 'lodash';

// 응답 인터셉터
axios.interceptors.response.use(
    function (response) {
        return response;
    },
    function (error) {
        if (error.response.data.code === 'ForbiddenException') {
            location.href = `/auth/sign-in?returnUrl=${location.pathname}${location.search}`;
        }

        return Promise.reject(error);
    },
);

export async function fetch(config) {
    let defaultOption = {
        headers: _.merge({ 'X-Requested-With': 'XMLHttpRequest' }, config.headers || {}),
    };

    config = _.merge(defaultOption, config);

    return axios(config);
}
