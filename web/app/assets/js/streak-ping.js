/**
 * Streak Ping — logs daily activity when user opens any tool.
 * Include on every tool page:
 *   <script src="/assets/js/streak-ping.js" data-tool="biblia"></script>
 */
(function() {
  var script = document.currentScript;
  var tool = (script && script.getAttribute('data-tool')) || '';
  var key = 'ybb_streak_pinged_' + new Date().toISOString().slice(0, 10);

  // Only ping once per day per tool
  if (sessionStorage.getItem(key + '_' + tool)) return;

  fetch('/tool-api.php?action=streak_log', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ tool: tool })
  }).then(function(r) {
    if (r.ok) sessionStorage.setItem(key + '_' + tool, '1');
  }).catch(function() {});
})();
