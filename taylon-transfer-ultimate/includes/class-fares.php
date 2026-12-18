<?php
/** Stateless pricing shared by the public quote, booking and checkout. */
final class TTU_Fares {
    private const RATES = ['airport' => 'short_price', 'long-distance' => 'long_price'];
    private const MINIMUMS = ['passengers' => 1, 'luggage' => 0, 'hand_luggage' => 0, 'baby_seats' => 0];

    public static function options(array $fleet, array $request): array {
        $type = $request['booking_type'] ?? 'airport';
        if (!is_string($type) || !isset(self::RATES[$type])) {
            throw new InvalidArgumentException('Select an available transfer type.');
        }
        $party = [];
        foreach (self::MINIMUMS as $key => $min) {
            $raw = $request[$key] ?? $min;
            if ((!is_int($raw) && !is_string($raw)) || !preg_match('/^[0-9]{1,3}$/D', (string)$raw)
                || (int)$raw < $min || (int)$raw > 127) {
                throw new InvalidArgumentException('Check passenger and baggage counts.');
            }
            $party[$key] = (int)$raw;
        }
        if ($party['baby_seats'] > $party['passengers']) {
            throw new InvalidArgumentException('Include children in the passenger count.');
        }
        $offers = [];
        foreach ($fleet as $vehicle) {
            if (empty($vehicle['active']) || empty($vehicle['name'])) continue;
            foreach ($party as $key => $count) {
                if ($count > (int)($vehicle[$key] ?? 0)) continue 2;
            }
            $rate = (string)($vehicle[self::RATES[$type]] ?? '');
            if (!preg_match('/^(\d{1,7})(?:\.(\d{1,2}))?$/D', $rate, $parts)) continue;
            $base = 100 * (int)$parts[1] + (int)str_pad($parts[2] ?? '', 2, '0');
            if ($base < 1) continue;
            $seats = 500 * $party['baby_seats'];
            $offers[] = [
                'name' => $vehicle['name'], 'passengers' => (int)$vehicle['passengers'],
                'bags' => (int)($vehicle['luggage'] ?? 0), 'currency' => 'EUR',
                'base' => $base, 'seats' => $seats, 'total' => $base + $seats
            ];
        }
        usort($offers, static function ($a, $b) {
            return [$a['total'], $a['name']] <=> [$b['total'], $b['name']];
        });
        return $offers;
    }

    public static function selected(array $fleet, array $request): array {
        foreach (self::options($fleet, $request) as $offer) {
            if ($offer['name'] === ($request['vehicle_type'] ?? null)) return $offer;
        }
        throw new InvalidArgumentException('Choose an available vehicle with enough capacity.');
    }
}
