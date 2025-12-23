<?php
namespace App\Services;

class PlagiarismService
{
    public static function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }

    // Make k-word shingles (default k=5)
    public static function shingles(string $text, int $k = 5): array
    {
        $text = self::normalize($text);
        if ($text === '') return [];
        $words = explode(' ', $text);
        $n = count($words);
        $shingles = [];
        if ($n < $k) {
            // fallback: use whole text as one shingle
            $shingles[] = hash('sha1', implode(' ', $words));
            return array_values(array_unique($shingles));
        }
        for ($i = 0; $i <= $n - $k; $i++) {
            $sh = implode(' ', array_slice($words, $i, $k));
            $shingles[] = hash('sha1', $sh);
        }
        return array_values(array_unique($shingles));
    }

    public static function jaccard(array $setA, array $setB): float
    {
        $a = array_unique($setA);
        $b = array_unique($setB);
        if (empty($a) && empty($b)) return 0.0;
        $inter = count(array_intersect($a, $b));
        $union = count(array_unique(array_merge($a, $b)));
        return $union === 0 ? 0.0 : ($inter / $union);
    }

    // Optional: find example matching fragments (naive, use k=5 words sliding)
    public static function matchingFragments(string $a, string $b, int $k = 5, int $limit = 10): array
    {
        $aNorm = self::normalize($a);
        $bNorm = self::normalize($b);
        $aw = explode(' ', $aNorm);
        $bw = explode(' ', $bNorm');
        $frags = [];
        $seen = [];
        $n = count($aw);
        for ($i = 0; $i <= $n - $k; $i++) {
            $frag = implode(' ', array_slice($aw, $i, $k));
            $hash = hash('sha1', $frag);
            // check if frag exists in b by simple strpos (fast enough for prototype)
            if (strpos($bNorm, $frag) !== false && !isset($seen[$hash])) {
                $frags[] = $frag;
                $seen[$hash] = true;
                if (count($frags) >= $limit) break;
            }
        }
        return $frags;
    }

    // Compare one submission against many submissions
    public static function compareAgainstAll(string $baseText, array $others, int $k = 5): array
    {
        $baseSh = self::shingles($baseText, $k);
        $results = [];

        foreach ($others as $o) {
            if (empty($o->text)) continue;
            $otherSh = self::shingles($o->text, $k);
            $score = self::jaccard($baseSh, $otherSh);
            $frags = self::matchingFragments($baseText, $o->text, $k, 8);
            $results[] = [
                'submission_id' => $o->id,
                'title' => $o->title,
                'score' => round($score * 100, 2),
                'fragments' => $frags,
            ];
        }

        usort($results, fn($a,$b) => $b['score'] <=> $a['score']);
        return $results;
    }
}
