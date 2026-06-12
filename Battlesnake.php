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
            'author' => 'thesodbuster', // TODO: Your Battlesnake username
            'color' => '#14c0c9', // TODO: Choose color (hex, e.g. #FF5733)
            'head' => 'rbc-bowler', // TODO: Choose head
            'tail' => 'rbc-necktie', // TODO: Choose tail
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
        $isMoveSafe = [
            'up' => true,
            'down' => true,
            'left' => true,
            'right' => true,
        ];

        // Map a matrix with the possible points of 

        // Initiate basic survival protocol
        Battlesnake::initiateBasicSurvivalProtocol($gameState, $isMoveSafe);


        // // TODO: Step 2 - Prevent colliding with yourself
        // $myBody = $gameState['you']['body'];
        // $notHeadNorNeck = 2;
        // // If body is longer than head and neck iterate and make a safe decision
        // while ($notHeadNorNeck < count($myBody)) {
        //     // Horizontal check. Body part cannot be in front of nor behind the snake head on the X axis
        //     if ($myBody[$notHeadNorNeck] == ($myHead['x'] + 1)) {
        //         $isMoveSafe['right'] = false;
        //     } else if ($myBody[$notHeadNorNeck] == ($myHead['x'] - 1)) {
        //         $isMoveSafe['left'] = false;
        //     } else if ($myBody[$notHeadNorNeck] == ($myHead['y'] + 1)) {
        //         $isMoveSafe['up'] = false;
        //     } else if ($myBody[$notHeadNorNeck] == ($myHead['y'] - 1)) {
        //         $isMoveSafe['down'] = false;
        //     }

        //     // Increase index
        //     $notHeadNorNeck++;
        // }
        // TODO: Step 3 - Prevent colliding with other Battlesnakes
        // $opponents = $gameState['board']['snakes'];
        // // Create an array of which squares are currently occupied by other snakes in the game
        // // Fill enemy positions with default values of zero 
        // $enemyPositionsMatrix = array_fill(0, $boardWidth, array_fill(0, $boardHeight, 0));
        // // Iterate over each opponent and 
        // foreach ($opponents as $opponent) {
        //     /** We know the NEXT position of every enemy snake except the head.
        //      * this is because every position from the neck down will be in the position
        //      * of the piece in front of it. This means we can cross out the points of every enemy
        //      * snake except for the tail piece since that **likely** won't be there (unless enemy
        //      * gets a piece of food and expands)
        //      * */
        //     $oppIndex = 0; // Starting index of opponent snake
        //     $oppLength = $opponent['length']; // Length of opponent snake
        //     while ($oppIndex < $oppLength - 1) {
        //         // Get the body object at the current index of the opponent
        //         $enemyPosition = $opponent['body'][$oppIndex];
        //         // Plot index of the opoonent in the enemy matrix
        //         $enemyPositionsMatrix[$enemyPosition['x']][$enemyPosition['y']] = 1;

        //         // increase opp index
        //         $oppIndex++;
        //     }
        // }

        // Check my head position against enemy position matrix
        // First check to the right
        // if ($enemyPositionsMatrix[$myHead['x'] + 1][$myHead['y']] == 1) {
        //     $isMoveSafe['right'] = false;
        // } 
        // if ($enemyPositionsMatrix[$myHead['x'] - 1][$myHead['y']]) {
        //     $isMoveSafe['left'] = false;
        // }
        // if ($enemyPositionsMatrix[$myHead['x']][$myHead['y'] + 1]) {
        //     $isMoveSafe['up'] = false;
        // }
        // if ($enemyPositionsMatrix[$myHead['x']][$myHead['y'] - 1]) {
        //     $isMoveSafe['down'] = false;
        // }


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
        $food = $gameState['board']['food'];


        $turn = $gameState['turn'] ?? '?';
        error_log("MOVE {$turn}: {$nextMove}");

        return ['move' => $nextMove];
    }

    /**
     * Function to encapsulate basic survival for the battlesnake.
     * This is mainly for obvious decision making such as:
     *      - Don't hit the wall
     *      - Don't run into your own body
     * Takes in a 
     * @param $gameState 
     * @return $isMoveSafe - Address of the $isMoveSafe array to write to
     */
    public static function initiateBasicSurvivalProtocol(array $gameState, array &$isMoveSafe) {
        $myHead = $gameState['you']['body'][0];
        $myNeck = $gameState['you']['body'][1];

        // Make sure you don't turn 180 degrees
        if ($myNeck['x'] < $myHead['x']) {
            $isMoveSafe['left'] = false;
        } elseif ($myNeck['x'] > $myHead['x']) {
            $isMoveSafe['right'] = false;
        } elseif ($myNeck['y'] < $myHead['y']) {
            $isMoveSafe['down'] = false;
        } elseif ($myNeck['y'] > $myHead['y']) {
            $isMoveSafe['up'] = false;
        }

        // Get width of the board being played on
        $boardWidth = $gameState['board']['width'];
        // Check if move is safe in the POSITIVE X direction
        if ($myHead['x'] >= $boardWidth - 1) {
            // Snake is at it's limit in the positive X direction, so it cannot go right
            $isMoveSafe['right'] = false;
        }
        // Check if move is safe in the NEGATIVE X direction
        if ($myHead['x'] == 0) {
            // Snake is at it's limit in the positive X direction, so it cannot go right
            $isMoveSafe['left'] = false;
        }
        // Get height of the board being played on
        $boardHeight = $gameState['board']['height'];
        // Check if move is safe in the positive Y direction
        if ($myHead['y'] >= $boardHeight - 1) {
            // Snake is at it's limit in the positive Y direction, so it cannot go higher
            $isMoveSafe['up'] = false;
        }
        // Check if move is safe in the negative Y direction
        if ($myHead['y'] == 0) {
            // Snake cannot go down any further
            $isMoveSafe['down'] = false;
        }
    }

    /**
     * Function to prevent running into walls
     * @param $gameState
     * @param $isMoveSafe
     */
    public static function dontHitWalls(array $gameState, array &$isMoveSafe) {

    }

    /**
     * Possible implementation of Lee's algorithm to find best path to nearest food
     * 
     */
    public static function nearestFood(array $gameState) {

    }

    /** Function to  */
}
