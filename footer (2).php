<footer>
        <div class="footer-section">
            <h3>Time Across Timezones</h3>
            <div class="timezone-grid">
                <?php
                $timezones = [
                    'Asia/Manila' => 'Manila, PH',
                    'Asia/Tokyo' => 'Tokyo, JP',
                    'Asia/Singapore' => 'Singapore, SG',
                    'Asia/Hong_Kong' => 'Hong Kong, HK',
                    'Asia/Seoul' => 'Seoul, KR',
                    'Australia/Sydney' => 'Sydney, AU'
                ];
                
                foreach ($timezones as $tz => $city) {
                    $time = new DateTime('now', new DateTimeZone($tz));
                    echo '<div class="timezone-card">';
                    echo '<strong>' . $city . '</strong>';
                    echo '<div class="timezone-time">' . $time->format('g:i A') . '</div>';
                    echo '<div class="timezone-label">' . $tz . '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> Flight Schedule System. All rights reserved.
        </div>
    </footer>
</body>
</html>