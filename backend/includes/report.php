<?php

function dailyReport($pdo, $userId, $day)
{
    $statement = $pdo->prepare(
        "SELECT n.name, n.unit, n.daily_value, n.kind,
                COALESCE(SUM(e.servings * en.amount), 0) AS eaten
         FROM nutrients n
         LEFT JOIN entries e          ON e.user_id = :user_id AND e.eaten_on = :day
         LEFT JOIN entry_nutrients en ON en.entry_id = e.id AND en.nutrient_id = n.id
         GROUP BY n.id, n.name, n.unit, n.daily_value, n.kind
         ORDER BY n.id"
    );
    $statement->execute(["user_id" => $userId, "day" => $day]);

    $rows = [];
    foreach ($statement->fetchAll() as $row) {
        $dailyValue = (float) $row["daily_value"];
        $eaten = round((float) $row["eaten"], 2);
        $percent = $dailyValue > 0 ? (int) round($eaten / $dailyValue * 100) : 0;
        $rows[] = [
            "name" => $row["name"],
            "unit" => $row["unit"],
            "daily_value" => $dailyValue,
            "kind" => $row["kind"],
            "eaten" => $eaten,
            "percent" => $percent,
            "flag" => reportFlag($row["kind"], $percent),
        ];
    }
    return $rows;
}

// limit: stay under 100%. goal: reach 100%. none: no flag.
function reportFlag($kind, $percent)
{
    if ($kind === "limit") {
        if ($percent >= 100) {
            return "Over limit";
        }
        return $percent >= 80 ? "Near limit" : "OK";
    }
    if ($kind === "goal") {
        if ($percent >= 100) {
            return "Met";
        }
        return $percent < 50 ? "Low" : "Partway";
    }
    return "";
}
