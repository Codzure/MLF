<?php
/**
 * Matches Controller
 * Handles all match-related API endpoints
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/ApiResponse.php';

class MatchesController {
    
    private $conn;
    private $table = "matches";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    /**
     * GET /api/matches.php - Get all matches
     * Query params: status, limit, upcoming, recent
     */
    public function getMatches() {
        try {
            $status = $_GET['status'] ?? null;
            $limit = $_GET['limit'] ?? 10;
            $upcoming = $_GET['upcoming'] ?? false;
            $recent = $_GET['recent'] ?? false;
            
            $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
            $params = [];
            
            if ($status) {
                $query .= " AND status = ?";
                $params[] = $status;
            }
            
            if ($upcoming) {
                $query .= " AND match_date > NOW() AND status IN ('scheduled', 'live')";
            }
            
            if ($recent) {
                $query .= " AND match_date < NOW() AND status = 'finished'";
            }
            
            $query .= " ORDER BY match_date " . ($upcoming ? "ASC" : "DESC");
            $query .= " LIMIT ?";
            $params[] = (int)$limit;
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $matches = $stmt->fetchAll();
            
            // Format match data
            $formattedMatches = array_map([$this, 'formatMatch'], $matches);
            
            echo ApiResponse::success($formattedMatches, 'Matches retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve matches: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/matches.php?id=1 - Get single match
     */
    public function getMatch($id) {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            $match = $stmt->fetch();
            
            if (!$match) {
                echo ApiResponse::notFound('Match not found');
                return;
            }
            
            $formattedMatch = $this->formatMatch($match);
            echo ApiResponse::success($formattedMatch, 'Match retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve match: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /api/matches.php?next=1 - Get next upcoming match
     */
    public function getNextMatch() {
        try {
            $query = "SELECT * FROM " . $this->table . " 
                     WHERE match_date > NOW() AND status IN ('scheduled', 'live') 
                     ORDER BY match_date ASC LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $match = $stmt->fetch();
            
            if (!$match) {
                echo ApiResponse::success(null, 'No upcoming matches scheduled');
                return;
            }
            
            $formattedMatch = $this->formatMatch($match);
            echo ApiResponse::success($formattedMatch, 'Next match retrieved successfully');
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to retrieve next match: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /api/matches.php - Create new match
     */
    public function createMatch() {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Validate required fields
            $required = ['home_team', 'away_team', 'match_date', 'venue'];
            foreach ($required as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    echo ApiResponse::validation(['message' => "Field '$field' is required"]);
                    return;
                }
            }
            
            $query = "INSERT INTO " . $this->table . " 
                     (home_team, away_team, home_team_logo, away_team_logo, match_date, 
                      venue, league, matchday, match_description, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['home_team'],
                $data['away_team'],
                $data['home_team_logo'] ?? null,
                $data['away_team_logo'] ?? null,
                $data['match_date'],
                $data['venue'],
                $data['league'] ?? null,
                $data['matchday'] ?? null,
                $data['match_description'] ?? null,
                $data['status'] ?? 'scheduled'
            ]);
            
            if ($result) {
                $matchId = $this->conn->lastInsertId();
                echo ApiResponse::success(['id' => $matchId], 'Match created successfully', 201);
            } else {
                echo ApiResponse::error('Failed to create match');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to create match: ' . $e->getMessage());
        }
    }
    
    /**
     * PUT /api/matches.php?id=1 - Update match
     */
    public function updateMatch($id) {
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            // Check if match exists
            $checkQuery = "SELECT id FROM " . $this->table . " WHERE id = ?";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([$id]);
            
            if (!$checkStmt->fetch()) {
                echo ApiResponse::notFound('Match not found');
                return;
            }
            
            // Build update query dynamically
            $updateFields = [];
            $params = [];
            
            $allowedFields = ['home_team', 'away_team', 'home_team_logo', 'away_team_logo', 
                            'match_date', 'venue', 'league', 'matchday', 'status', 
                            'home_score', 'away_score', 'attendance', 'match_description'];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }
            
            if (empty($updateFields)) {
                echo ApiResponse::validation(['message' => 'No valid fields to update']);
                return;
            }
            
            $params[] = $id;
            $query = "UPDATE " . $this->table . " SET " . implode(', ', $updateFields) . " WHERE id = ?";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute($params);
            
            if ($result) {
                echo ApiResponse::success(['id' => $id], 'Match updated successfully');
            } else {
                echo ApiResponse::error('Failed to update match');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to update match: ' . $e->getMessage());
        }
    }
    
    /**
     * DELETE /api/matches.php?id=1 - Delete match
     */
    public function deleteMatch($id) {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                echo ApiResponse::success(null, 'Match deleted successfully');
            } else {
                echo ApiResponse::notFound('Match not found');
            }
            
        } catch (Exception $e) {
            echo ApiResponse::serverError('Failed to delete match: ' . $e->getMessage());
        }
    }
    
    /**
     * Format match data for response
     */
    private function formatMatch($match) {
        return [
            'id' => (int)$match['id'],
            'home_team' => $match['home_team'],
            'away_team' => $match['away_team'],
            'home_team_logo' => $match['home_team_logo'],
            'away_team_logo' => $match['away_team_logo'],
            'match_date' => $match['match_date'],
            'venue' => $match['venue'],
            'league' => $match['league'],
            'matchday' => $match['matchday'] ? (int)$match['matchday'] : null,
            'status' => $match['status'],
            'home_score' => $match['home_score'] ? (int)$match['home_score'] : null,
            'away_score' => $match['away_score'] ? (int)$match['away_score'] : null,
            'attendance' => $match['attendance'] ? (int)$match['attendance'] : null,
            'match_description' => $match['match_description'],
            'created_at' => $match['created_at'],
            'updated_at' => $match['updated_at']
        ];
    }
}
?>
