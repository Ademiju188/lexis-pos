<?php
class HappyHourNotifier
{
    private $happyHour;
    private $startTime;
    private $endTime;
    private $currentTime;

    public function __construct(float $happyHour, $startTime, $endTime, string $currentTime = null)
    {
        $this->happyHour = $happyHour;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->currentTime = $currentTime ?? date('H:i:s');
    }

    public function isActive(): bool
    {
        $start = strtotime($this->startTime);
        $end = strtotime($this->endTime);
        $now = strtotime($this->currentTime);

        if ($end < $start) { // Overnight case
            return $now >= $start || $now <= $end;
        }
        return $now >= $start && $now <= $end;
    }

    public function getNotice(): string
    {
        if (!$this->isActive()) {
            return '';
        }

        $endTimeFormatted = date('g:i A', strtotime($this->endTime));
        $discount = $this->happyHour;

        return <<<HTML
        <div class="happy-hour-alert alert alert-success" role="alert">
            🎉 HAPPY HOUR ACTIVE! Enjoy {$discount}% off until {$endTimeFormatted}!
        </div>
        HTML;
    }

    public function getJsAutoChecker(): string
    {
        $path =  Kwed::url_for('/config/check_happy_hour.php');
        return <<<JS
        <script>
        setInterval(function() {
            fetch("{$path}")
                .then(response => response.json())
                .then(data => {
                    const alertDiv = document.querySelector('.happy-hour-alert');
                    if (data.active) {
                        if (!alertDiv) {
                            document.body.insertAdjacentHTML('beforeend', `
                                <div class="happy-hour-alert alert alert-success" role="alert">
                                    🎉 HAPPY HOUR ACTIVE! Enjoy \${data.discount}% off until \${data.end_time}!
                                </div>
                            `);
                        }
                    } else if (alertDiv) {
                        alertDiv.remove();
                    }
                });
        }, 60000);
        </script>
        JS;
    }
}