<?php
include 'includes/header.php';

$domesticFlights = [
    [
        'flightNo' => 'PR 101',
        'airline' => 'Philippine Airlines',
        'from' => 'Manila (MNL)',
        'to' => 'Cebu (CEB)',
        'dep' => '2026-02-01 08:00',
        'duration' => 90,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Manila',
        'img' => 'img/plane1.png'
    ],
    [
        'flightNo' => '5J 234',
        'airline' => 'Cebu Pacific',
        'from' => 'Manila (MNL)',
        'to' => 'Davao (DVO)',
        'dep' => '2026-02-01 09:30',
        'duration' => 120,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Manila',
        'img' => 'img/plane2.png'
    ],
    [
        'flightNo' => 'Z2 450',
        'airline' => 'AirAsia Philippines',
        'from' => 'Manila (MNL)',
        'to' => 'Iloilo (ILO)',
        'dep' => '2026-02-01 11:00',
        'duration' => 75,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Manila',
        'img' => 'img/plane3.png'
    ],
    [
        'flightNo' => 'PR 789',
        'airline' => 'Philippine Airlines',
        'from' => 'Cebu (CEB)',
        'to' => 'Puerto Princesa (PPS)',
        'dep' => '2026-02-01 13:15',
        'duration' => 80,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Manila',
        'img' => 'img/plane4.png'
    ],
    [
        'flightNo' => '5J 888',
        'airline' => 'Cebu Pacific',
        'from' => 'Manila (MNL)',
        'to' => 'Bacolod (BCD)',
        'dep' => '2026-02-01 15:00',
        'duration' => 70,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Manila',
        'img' => 'img/plane5.png'
    ]
];

$internationalFlights = [
    [
        'flightNo' => 'JL 78',
        'airline' => 'Japan Airlines',
        'from' => 'Manila (MNL)',
        'to' => 'Tokyo (NRT)',
        'dep' => '2026-02-02 07:00',
        'duration' => 270,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Tokyo',
        'img' => 'img/plane6.png'
    ],
    [
        'flightNo' => 'SQ 915',
        'airline' => 'Singapore Airlines',
        'from' => 'Manila (MNL)',
        'to' => 'Singapore (SIN)',
        'dep' => '2026-02-02 10:00',
        'duration' => 240,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Singapore',
        'img' => 'img/plane7.png'
    ],
    [
        'flightNo' => 'KE 624',
        'airline' => 'Korean Air',
        'from' => 'Manila (MNL)',
        'to' => 'Seoul (ICN)',
        'dep' => '2026-02-02 12:00',
        'duration' => 255,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Seoul',
        'img' => 'img/plane8.png'
    ],
    [
        'flightNo' => 'CX 902',
        'airline' => 'Cathay Pacific',
        'from' => 'Manila (MNL)',
        'to' => 'Hong Kong (HKG)',
        'dep' => '2026-02-02 14:30',
        'duration' => 150,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Asia/Hong_Kong',
        'img' => 'img/plane9.png'
    ],
    [
        'flightNo' => 'QF 20',
        'airline' => 'Qantas',
        'from' => 'Manila (MNL)',
        'to' => 'Sydney (SYD)',
        'dep' => '2026-02-02 19:00',
        'duration' => 480,
        'originTZ' => 'Asia/Manila',
        'destTZ' => 'Australia/Sydney',
        'img' => 'img/plane10.png'
    ]
];

function getFlightStatus($depTime, $originTZ) {
    $now = new DateTime('now', new DateTimeZone($originTZ));
    $departure = new DateTime($depTime, new DateTimeZone($originTZ));
    $diff = $now->diff($departure);
    
    $minutesUntil = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
    
    if ($diff->invert) {
        return ['status' => 'Departed', 'class' => 'status-departed'];
    } elseif ($minutesUntil <= 30) {
        return ['status' => 'Boarding', 'class' => 'status-boarding'];
    } else {
        return ['status' => 'On Time', 'class' => 'status-ontime'];
    }
}
?>

<div class="section-header">
    <h2>Domestic Flights</h2>
</div>

<section class="cards">
    <?php foreach ($domesticFlights as $flight): ?>
        <?php
            $depTime = new DateTime($flight['dep'], new DateTimeZone($flight['originTZ']));
            $arrTime = clone $depTime;
            $arrTime->add(new DateInterval('PT' . $flight['duration'] . 'M'));
            $arrTime->setTimezone(new DateTimeZone($flight['destTZ']));
            
            $duration = $depTime->diff($arrTime);
            $status = getFlightStatus($flight['dep'], $flight['originTZ']);
        ?>

        <div class="card">
            <img src="<?php echo $flight['img']; ?>" alt="<?php echo $flight['airline']; ?>">
            <div class="card-content">
                <span class="card-badge">Domestic</span>
                <h3><?php echo $flight['flightNo']; ?></h3>
                
                <div class="card-meta">
                    <div class="card-meta-item">
                        <span>✈️</span>
                        <strong><?php echo $flight['airline']; ?></strong>
                    </div>
                </div>
                
                <div class="card-route">
                    <div class="route-point">
                        <span class="route-label">From</span>
                        <div class="route-location"><?php echo $flight['from']; ?></div>
                    </div>
                    <div class="route-arrow">→</div>
                    <div class="route-point">
                        <span class="route-label">To</span>
                        <div class="route-location"><?php echo $flight['to']; ?></div>
                    </div>
                </div>

                <div class="card-times">
                    <div class="time-block">
                        <span class="time-label">Departure</span>
                        <span class="time-value"><?php echo $depTime->format('g:i A'); ?></span>
                        <span class="date-value"><?php echo $depTime->format('D, M j'); ?></span>
                    </div>
                    
                    <div class="duration-block">
                        <span class="duration-icon">⏱</span>
                        <span class="duration-value">
                            <?php echo $duration->h . 'h ' . $duration->i . 'm'; ?>
                        </span>
                    </div>
                    
                    <div class="time-block">
                        <span class="time-label">Arrival</span>
                        <span class="time-value"><?php echo $arrTime->format('g:i A'); ?></span>
                        <span class="date-value"><?php echo $arrTime->format('D, M j'); ?></span>
                    </div>
                </div>

                <div class="timezone-info">
                    <span class="tz-badge"><?php echo $flight['originTZ']; ?></span>
                </div>

                <div style="text-align: center; margin-top: 15px;">
                    <span class="status-badge <?php echo $status['class']; ?>">
                        <?php echo $status['status']; ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<div class="section-header">
    <h2>International Flights</h2>
</div>

<section class="cards">
    <?php foreach ($internationalFlights as $flight): ?>
        <?php
            $depTime = new DateTime($flight['dep'], new DateTimeZone($flight['originTZ']));
            $arrTime = clone $depTime;
            $arrTime->add(new DateInterval('PT' . $flight['duration'] . 'M'));
            $arrTime->setTimezone(new DateTimeZone($flight['destTZ']));
            
            $duration = $depTime->diff($arrTime);
            $status = getFlightStatus($flight['dep'], $flight['originTZ']);
        ?>

        <div class="card">
            <img src="<?php echo $flight['img']; ?>" alt="<?php echo $flight['airline']; ?>">
            <div class="card-content">
                <span class="card-badge">International</span>
                <h3><?php echo $flight['flightNo']; ?></h3>
                
                <div class="card-meta">
                    <div class="card-meta-item">
                        <span>✈️</span>
                        <strong><?php echo $flight['airline']; ?></strong>
                    </div>
                </div>
                
                <div class="card-route">
                    <div class="route-point">
                        <span class="route-label">From</span>
                        <div class="route-location"><?php echo $flight['from']; ?></div>
                    </div>
                    <div class="route-arrow">→</div>
                    <div class="route-point">
                        <span class="route-label">To</span>
                        <div class="route-location"><?php echo $flight['to']; ?></div>
                    </div>
                </div>

                <div class="card-times">
                    <div class="time-block">
                        <span class="time-label">Departure</span>
                        <span class="time-value"><?php echo $depTime->format('g:i A'); ?></span>
                        <span class="date-value"><?php echo $depTime->format('D, M j'); ?></span>
                    </div>
                    
                    <div class="duration-block">
                        <span class="duration-icon">⏱</span>
                        <span class="duration-value">
                            <?php echo $duration->h . 'h ' . $duration->i . 'm'; ?>
                        </span>
                    </div>
                    
                    <div class="time-block">
                        <span class="time-label">Arrival</span>
                        <span class="time-value"><?php echo $arrTime->format('g:i A'); ?></span>
                        <span class="date-value"><?php echo $arrTime->format('D, M j'); ?></span>
                    </div>
                </div>

                <div class="timezone-info-multi">
                    <span class="tz-badge origin"><?php echo $flight['originTZ']; ?></span>
                    <span class="tz-arrow">→</span>
                    <span class="tz-badge dest"><?php echo $flight['destTZ']; ?></span>
                </div>

                <div style="text-align: center; margin-top: 15px;">
                    <span class="status-badge <?php echo $status['class']; ?>">
                        <?php echo $status['status']; ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php include 'includes/footer.php'; ?>