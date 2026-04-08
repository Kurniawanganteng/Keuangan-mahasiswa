<?php  
  class Budget extends Base {
    function __construct($pdo) {
      $this->pdo = $pdo;
    }

    // To check validity of the set budget (Reset monthly)
    public function budget_validity_checker($UserId){
      $stmt = $this->pdo->prepare("SELECT RDATE FROM budget WHERE UserId = :user");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $r = $stmt->fetch(PDO::FETCH_OBJ);
      
      if ($r == NULL) return true;

      // Check if the budget's month matches the current month
      $budget_month = date('m', strtotime($r->RDATE));
      $budget_year = date('Y', strtotime($r->RDATE));
      $current_month = date('m');
      $current_year = date('Y');

      return ($budget_month === $current_month && $budget_year === $current_year);
    }

    // To set the budget
    public function setbudget($UserId, $budget) {
      $stmt = $this->pdo->prepare("INSERT INTO budget(UserId, Budget) VALUES(:user , :amount)");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":amount", $budget, PDO::PARAM_INT);
      $stmt->execute();
    }

    // To check the current budget
    public function checkbudget($UserId) {
      $stmt = $this->pdo->prepare("SELECT Budget AS currentbudget FROM budget WHERE UserId=:user");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->execute();
      $rows = $stmt->fetch(PDO::FETCH_OBJ);
      return ($rows) ? (float)$rows->currentbudget : NULL;
    }

    // To update current budget
    public function updatebudget($UserId, $budget) {
      $stmt = $this->pdo->prepare("UPDATE budget SET Budget = :amount, RDATE = CURRENT_TIMESTAMP() WHERE UserId = :user");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->bindParam(":amount", $budget, PDO::PARAM_INT);
      $stmt->execute();
    }
    
    // To delete the monthly budget record (Once the month changes)
    public function del_budget_record($UserId){
      $stmt = $this->pdo->prepare("DELETE FROM budget WHERE UserId = :user");
      $stmt->bindParam(":user", $UserId, PDO::PARAM_INT);
      $stmt->execute();
    }


  }