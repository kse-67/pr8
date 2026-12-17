<?php
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');

echo "retry: 2000\n\n";

for ($i = 1; $i <= 10; $i++) {
    echo "id: $i\n";
    echo "event: notice\n";
    echo 'data: ' . json_encode(['text' => 'Событие ' . $i], JSON_UNESCAPED_UNICODE) . "\n\n";
    @ob_flush();
    flush();

    if ($i === 5) {
        echo "id: warning-1\n";
        echo "event: warning\n";
        echo 'data: ' . json_encode(['text' => 'Предупреждение'], JSON_UNESCAPED_UNICODE) . "\n\n";
        @ob_flush();
        flush();
    }

    sleep(2);
}