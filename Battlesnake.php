<?php

declare(strict_types=1);

/**
 * Battlesnake game logic.
 * See https://docs.battlesnake.com/quickstart and https://docs.battlesnake.com/api/webhooks
 */
final class Battlesnake
{
    /** Called when you register your Battlesnake (GET /). */
    public static function info(): array
    {
        error_log('INFO');

        return [
            'apiversion' => '1',
            'author' => 'Jacob Reichle', // TODO: Your Battlesnake username
            'color' => '#006778', // TODO: Choose color (hex, e.g. #FF5733)
            'head' => 'tiger-king', // TODO: Choose head
            'tail' => 'weight', // TODO: Choose tail
        ];
    }

    /** Called when a game starts (POST /start). */
    public static function start(array $gameState): void
    {
        error_log('GAME START');
    }

    /** Called when a game ends (POST /end). */
    public static function end(array $gameState): void
    {
        error_log("GAME OVER\n");
    }

    /**
     * Called every turn (POST /move).
     * Valid moves: up, down, left, right.
     */
    public static function move(array $gameState): array
    {
        // Array of possible moves - default to safe
        $isMoveSafe = [
            'up' => true,
            'down' => true,
            'left' => true,
            'right' => true,
        ];
        // Basic survival protocol
        Battlesnake::basicSurvivalProtocol($gameState, $isMoveSafe);
    

        $safeMoves = [];
        foreach ($isMoveSafe as $move => $safe) {
            if ($safe) {
                $safeMoves[] = $move;
            }
        }

        if ($safeMoves === []) {
            $turn = $gameState['turn'] ?? '?';
            error_log("MOVE {$turn}: No safe moves detected! Moving down");
            return ['move' => 'down'];
        }

        $nextMove = $safeMoves[array_rand($safeMoves)];

        // TODO: Step 4 - Move towards food instead of random
        // $food = $gameState['board']['food'];

        $turn = $gameState['turn'] ?? '?';
        error_log("MOVE {$turn}: {$nextMove}");

        $shouts = [
            "SHOUT 1",
            "SHOUT 2",
            "SHOUT 3"
        ];

        return [
            'move' => $nextMove,
            'shout' => Battlesnake::randomShout($shouts)
        ];
    }

    /**
     * Function to determine safe directions based on previous turn's matrix
     * @param array $gameState
     * @param array $isMoveSafe - Address of this array to write to
     * @return void
     */
    public static function basicSurvivalProtocol (array $gameState, &$isMoveSafe) {
        // Useful board variables
        $boardHeight = $gameState['board']['height'];
        $boardWidth = $gameState['board']['width'];
        // (x,y) position of my Michael's head
        $myHead = $gameState['you']['head'];

        // Matrix that represents every tile on the board
        $theMatrix = array_fill(0, $boardWidth, array_fill(0, $boardHeight, 0));

        // Plot every snake on the board except for their tails
        foreach ($gameState['board']['snakes'] as $snake) {
            // Get the length of the current snake and starting index
            $snekIndex = 0;
            $snekLength = $snake['length'];
            while ($snekIndex < $snekLength) {
                // (x,y) variable of the snake body part
                $snekPosition = $snake['body'][$snekIndex];

                // Set the corresponding (x,y) position on the matrix to occupied
                $theMatrix[$snekPosition['x']][$snekPosition['y']] = 1;

                // Increase current iteration index
                $snekIndex++;
            }
        }

        // Using our matrix, check which direction is favorable
        // This is where a decion order / priority should be inserted, for now it will just prioritize 
        // going right, then clockwise from there
        // See if we can go right
        if (!isset($theMatrix[$myHead['x'] + 1][$myHead['y']]) || $theMatrix[$myHead['x'] + 1][$myHead['y']] == 1) {
            // We cannot go right
            $isMoveSafe['right'] = false;
        }
        if (!isset($theMatrix[$myHead['x'] - 1][$myHead['y']]) || $theMatrix[$myHead['x'] - 1][$myHead['y']] == 1) {
            // We cannot go right
            $isMoveSafe['left'] = false;
        }
        if (!isset($theMatrix[$myHead['x']][$myHead['y'] + 1]) || $theMatrix[$myHead['x']][$myHead['y'] + 1] == 1) {
            // We cannot go right
            $isMoveSafe['up'] = false;
        }
        if (!isset($theMatrix[$myHead['x']][$myHead['y'] - 1]) || $theMatrix[$myHead['x']][$myHead['y'] - 1] == 1) {
            // We cannot go right
            $isMoveSafe['down'] = false;
        }
    }

    /**
     * Get a random shout and return it
     * @param array shouts
     * @return string shout
     */
    public static function randomShout(array $shouts) {

        // Return a random index of the array
        $randomKey = array_rand($shouts);
        return $shouts[$randomKey];
    }
}
