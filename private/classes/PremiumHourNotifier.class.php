<?php
class PremiumHourNotifier
{
    private $premiumHour;
    private $startTime;
    private $endTime;
    private $currentTime;

    public function __construct(float $premiumHour, $startTime, $endTime, string $currentTime = null)
    {
        $this->premiumHour = $premiumHour;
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
        $discount = $this->premiumHour;

        return <<<HTML
        <div class="premium-hour-alert alert alert-success" role="alert">
            🎉 PREMIUM HOUR ACTIVE! Enjoy {$discount}% off until {$endTimeFormatted}!
        </div>
        HTML;
    }

    public function getJsAutoChecker(): string
    {
        $path =  Kwed::url_for('/config/check_premium_hour.php');
        return <<<JS
        <script>
        setInterval(function() {
            fetch("{$path}")
                .then(response => response.json())
                .then(data => {
                    const alertDiv = document.querySelector('.premium-hour-alert');
                    if (data.active) {
                        if (!alertDiv) {
                            document.body.insertAdjacentHTML('beforeend', `
                                <div class="premium-hour-alert alert alert-success" role="alert">
                                    🎉 PREMIUM HOUR ACTIVE! Enjoy \${data.discount}% off until \${data.end_time}!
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