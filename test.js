import http from 'k6/http';
import { sleep, check, group } from 'k6';

export let options = {
  stages: [
    { duration: '10s', target: 10 },
    { duration: '30s', target: 50 },
    { duration: '10s', target: 0  },
  ],
  thresholds: {
    http_req_duration: ['p(95)<500'],
    http_req_failed:   ['rate<0.01'],
  },
};

const BASE = 'http://127.0.0.1:8000';

export default function () {
  group('Homepage', function () {
    let res = http.get(`${BASE}/`);
    check(res, {
      'homepage status 200':    (r) => r.status === 200,
      'homepage < 500ms':       (r) => r.timings.duration < 500,
    });
  });

  sleep(0.5);

  group('Halaman Login', function () {
    let res = http.get(`${BASE}/login`);
    check(res, {
      'login status 200':  (r) => r.status === 200,
      'login < 500ms':     (r) => r.timings.duration < 500,
    });
  });

  sleep(0.5);

  group('Halaman Register', function () {
    let res = http.get(`${BASE}/register`);
    check(res, {
      'register status 200': (r) => r.status === 200,
      'register < 500ms':    (r) => r.timings.duration < 500,
    });
  });

  sleep(1);
}
