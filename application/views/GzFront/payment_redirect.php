<div style="max-width:720px;margin:60px auto;font-family:Arial,sans-serif;">
  <h2>Redirecting to secure payment (DEV)</h2>
  <p>Please wait…</p>
</div>

<script>
(function () {
  try {
    const raw = sessionStorage.getItem('sr_pay_post_payload');
    const actionUrl = sessionStorage.getItem('sr_pay_post_action');

    if (!raw || !actionUrl) {
      document.body.innerHTML = '<div style="max-width:720px;margin:60px auto;font-family:Arial,sans-serif;">' +
        '<h2>Missing checkout payload</h2>' +
        '<p>Go back and try again.</p>' +
        '</div>';
      return;
    }

    const payload = JSON.parse(raw);

    // cleanup immediately to prevent accidental re-submits on refresh
    sessionStorage.removeItem('sr_pay_post_payload');
    sessionStorage.removeItem('sr_pay_post_action');

    const f = document.createElement('form');
    f.method = 'POST';
    f.action = actionUrl;

    // payload is array of [key, value]
    payload.forEach(([k, v]) => {
      const inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = k;
      inp.value = v;
      f.appendChild(inp);
    });

    document.body.appendChild(f);
    f.submit();

  } catch (e) {
    console.error(e);
    document.body.innerHTML = '<div style="max-width:720px;margin:60px auto;font-family:Arial,sans-serif;">' +
      '<h2>Error</h2><p>Could not continue.</p></div>';
  }
})();
</script>
