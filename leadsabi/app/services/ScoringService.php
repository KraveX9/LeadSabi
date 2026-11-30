<?php
class ScoringService {
    public static function calculate($budget, $location, $type, $timeline) {
        $score = 0;
        if ($budget >= 1000000) $score += 40;
        if (!empty($location) && strlen($location) > 3) $score += 20;
        if (!empty($type)) $score += 10;
        if (stripos($timeline, 'urgent') !== false) $score += 30;
        elseif (stripos($timeline, 'month') !== false) $score += 15;
        else $score -= 50;
        return max(0, min(100, $score));
    }
}