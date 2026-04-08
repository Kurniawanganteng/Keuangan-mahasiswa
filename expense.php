<?php  
  class Expense extends Base {
    function __construct($pdo) {
      $this->pdo = $pdo;
    }

    // Returns total expense amount within n days from now
    public function expenses($UserId, $n) {
      $stmt = $this->pdo->prepare("SELECT SUM(Cost) AS TOTAL FROM expense WHERE UserId = :UserId AND DATE(`Date`) >= CURDATE() - INTERVAL :n DAY");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":n", $n, PDO::PARAM_INT);
      $stmt->execute();
      $today = $stmt->fetch(PDO::FETCH_OBJ);
      return ($today && $today->TOTAL) ? (float)$today->TOTAL : 0;
      }
    
    // Returns yesterday's expense amount
    public function yesterday_expenses($UserId) {
      $stmt = $this->pdo->prepare("SELECT SUM(Cost) AS TOTAL FROM expense WHERE UserId = :UserId AND DATE(`Date`) = CURDATE() - INTERVAL 1 DAY");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $yest = $stmt->fetch(PDO::FETCH_OBJ);
      return ($yest && $yest->TOTAL) ? (float)$yest->TOTAL : 0;
    }

    // Returns total expense amount till date
    public function totalexp($UserId) {
      $stmt = $this->pdo->prepare("SELECT SUM(Cost) AS TOTAL FROM expense WHERE UserId = :UserId");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $total = $stmt->fetch(PDO::FETCH_OBJ);
      return ($total && $total->TOTAL) ? (float)$total->TOTAL : 0;
    }


    // Expenses of Current Month(Datewise)
    public function current_month_expenses($UserId) {
      $stmt = $this->pdo->prepare("SELECT SUM(Cost) AS exp1 FROM expense WHERE UserId = :UserId AND MONTH(Date) = MONTH(CURRENT_DATE()) AND YEAR(Date) = YEAR(CURRENT_DATE())");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $rows2 = $stmt->fetch(PDO::FETCH_OBJ);
      return ($rows2 && $rows2->exp1) ? (float)$rows2->exp1 : 0;
    }

    // Expenses of Current Year
    public function current_year_expenses($UserId) {
      $stmt = $this->pdo->prepare("SELECT SUM(Cost) AS exp1 FROM expense WHERE UserId = :UserId AND YEAR(Date) = YEAR(CURRENT_DATE())");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $rows2 = $stmt->fetch(PDO::FETCH_OBJ);
      return ($rows2 && $rows2->exp1) ? (float)$rows2->exp1 : 0;
    }

    // Returns expense records between 2 given dates
    public function dtwise($UserId, $FROM, $TO){
      $stmt = $this->pdo->prepare("SELECT * FROM expense WHERE (Date >= :fromdate AND Date <= (:todate + INTERVAL 1 DAY)) AND UserId = :user ORDER BY Date");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":fromdate", $FROM, PDO::PARAM_STR); 
      $stmt->bindParam(":todate", $TO, PDO::PARAM_STR);
      $stmt->execute();
      $dt = $stmt->fetchAll(PDO::FETCH_OBJ);
      if($dt == NULL)
      {
        return NULL;
      }
      else
      {
        return $dt;
      }
    }

    // Returns expense records between any two given months
    public function mthwise($UserId, $FROM, $TO){
      $stmt = $this->pdo->prepare("SELECT * FROM expense WHERE (Date >= :fromdate AND Date <= (:todate + INTERVAL 1 MONTH)) AND UserId = :user ORDER BY Date ");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":fromdate", $FROM, PDO::PARAM_STR); 
      $stmt->bindParam(":todate", $TO, PDO::PARAM_STR);
      $stmt->execute();
      $rows = $stmt->fetchAll(PDO::FETCH_OBJ);
      if($rows == NULL)
      {
        return NULL;
      }
      else
      {
        return $rows;
      }
    }

    // Returns expense records(rows) between any two given years
    public function yrwise($UserId, $FROM, $TO){
      $stmt = $this->pdo->prepare("SELECT * FROM expense WHERE (EXTRACT(year FROM Date) >= :fromdate AND EXTRACT(year FROM Date) <= (:todate)) AND UserId = :user ORDER BY Date");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":fromdate", $FROM, PDO::PARAM_STR); 
      $stmt->bindParam(":todate", $TO, PDO::PARAM_STR);
      $stmt->execute();
      $dt = $stmt->fetchAll(PDO::FETCH_OBJ);
      if($dt == NULL)
      {
        return NULL;
      }
      else
      {
        return $dt;
      }
    }
    
    // Returns all rows from expense table
    public function allexp($UserId) {
      $stmt = $this->pdo->prepare("SELECT * FROM expense WHERE UserId = :UserId ORDER BY Date");
      $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $total = $stmt->fetchall(PDO::FETCH_OBJ);
      if($total == NULL)
      {
        return array();
      }
      else
      return $total;
    }

    // Add new expense
    public function addExpense($UserId, $Item, $Amount, $Date, $AccountId = null, $Category = 'Lainnya') {
        $stmt = $this->pdo->prepare("INSERT INTO expense (UserId, Item, Cost, Date, AccountId, Category) VALUES (:UserId, :Item, :Cost, :Date, :AccountId, :Category)");
        $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
        $stmt->bindParam(":Item", $Item, PDO::PARAM_STR);
        $stmt->bindParam(":Cost", $Amount, PDO::PARAM_STR);
        $stmt->bindParam(":Date", $Date, PDO::PARAM_STR);
        $stmt->bindParam(":AccountId", $AccountId, PDO::PARAM_INT);
        $stmt->bindParam(":Category", $Category, PDO::PARAM_STR);
        $stmt->execute();
        $expenseId = $this->pdo->lastInsertId();

        // Log to transactions table
        try {
            $tstmt = $this->pdo->prepare("INSERT INTO transactions (UserId, SourceType, SourceID, AccountId, Category, Description, Amount, Date) VALUES (:UserId, 'expense', :SourceID, :AccountId, :Category, :Description, :Amount, :Date)");
            $tstmt->bindParam(':UserId', $UserId, PDO::PARAM_INT);
            $tstmt->bindParam(':SourceID', $expenseId, PDO::PARAM_INT);
            $tstmt->bindParam(':AccountId', $AccountId, PDO::PARAM_INT);
            $tstmt->bindParam(':Category', $Category, PDO::PARAM_STR);
            $tstmt->bindParam(':Description', $Item, PDO::PARAM_STR);
            $tstmt->bindParam(':Amount', $Amount, PDO::PARAM_STR);
            $tstmt->bindParam(':Date', $Date, PDO::PARAM_STR);
            $tstmt->execute();
        } catch (Exception $e) {
            // ignore
        }

        return $expenseId;
    }

    // Update expense
    public function updateExpense($ExpenseId, $Item, $Amount, $Date, $AccountId = null, $Category = 'Lainnya') {
        $stmt = $this->pdo->prepare("UPDATE expense SET Item = :Item, Cost = :Cost, Date = :Date, AccountId = :AccountId, Category = :Category WHERE ID = :ExpenseId");
        $stmt->bindParam(":ExpenseId", $ExpenseId, PDO::PARAM_INT);
        $stmt->bindParam(":Item", $Item, PDO::PARAM_STR);
        $stmt->bindParam(":Cost", $Amount, PDO::PARAM_STR);
        $stmt->bindParam(":Date", $Date, PDO::PARAM_STR);
        $stmt->bindParam(":AccountId", $AccountId, PDO::PARAM_INT);
        $stmt->bindParam(":Category", $Category, PDO::PARAM_STR);
        $stmt->execute();

        // Update transaction record too
        try {
            $tstmt = $this->pdo->prepare("UPDATE transactions SET Description = :Description, Amount = :Amount, Category = :Category, Date = :Date WHERE SourceType = 'expense' AND SourceID = :SourceID");
            $tstmt->bindParam(':Description', $Item, PDO::PARAM_STR);
            $tstmt->bindParam(':Amount', $Amount, PDO::PARAM_STR);
            $tstmt->bindParam(':Category', $Category, PDO::PARAM_STR);
            $tstmt->bindParam(':Date', $Date, PDO::PARAM_STR);
            $tstmt->bindParam(':SourceID', $ExpenseId, PDO::PARAM_INT);
            $tstmt->execute();
        } catch (Exception $e) {
            // ignore
        }
    }

    // Returns a particular expense record(with given expense id)
    public function delexp($ID){
      $stmt = $this->pdo->prepare("DELETE FROM expense WHERE ID = :id");
      $stmt->bindParam(":id", $ID, PDO::PARAM_INT);
      $stmt->execute();

      // Delete from transactions too
      try {
          $tstmt = $this->pdo->prepare("DELETE FROM transactions WHERE SourceType = 'expense' AND SourceID = :SourceID");
          $tstmt->bindParam(':SourceID', $ID, PDO::PARAM_INT);
          $tstmt->execute();
      } catch (Exception $e) {
          // ignore
      }
    }



  }