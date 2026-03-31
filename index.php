<?php 
$conn = new mysqli("localhost","root","","frauddetection"); 
if($conn->connect_error) die("Connection failed"); 
$card = isset($_GET['cardno']) ? $_GET['cardno'] : ''; 
$result_msg = ""; 
$transactions = []; 
if($card != "") { 
    $sql = "SELECT c.name, c.city as home_city, t.trans_date, t.merchant, t.amount, t.location  
            FROM Transactions t  
            JOIN CreditCards cc ON t.card_no = cc.card_no  
            JOIN Customers c ON cc.cust_id = c.cust_id  
            WHERE t.card_no = ?  
            ORDER BY t.trans_date DESC LIMIT 50"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("s",$card); 
    $stmt->execute(); 
    $res = $stmt->get_result(); 
    $transactions = $res->fetch_all(MYSQLI_ASSOC); 
      $fraud = false; 
    if(count($transactions)>0){ 
        $home = $transactions[0]['home_city']; 
        foreach($transactions as $t){ 
            if($t['amount'] > 30000 || $t['location'] != $home){ 
                $fraud = true; break; 
            } 
        } 
        $result_msg = $fraud ? "<h1 class='fraud'>FRAUD DETECTED!</h1>" : "<h1 class='safe'>TransactionSafe</h1>"; 
  } else { 
        $result_msg = "<h2>No transactions found for this card</h2>"; 
    } 
 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="UTF-8"> 
<title>Advanced Credit Card Fraud Detection System</title> 
<style> 
    body{font-family:Segoe UI;background:linear
gradient(135deg,#667eea,#764ba2);color:#fff;padding:20px;text-align:center}
   h1{font-size:48px;margin:10px} 
    .fraud{color:#e74c3c} 
    .safe{color:#27ae60} 
    input,button{padding:15px 30px;font-size:22px;border-radius:12px;border:none;margin:15px} 
    input{width:450px} 
    button{background:#e74c3c;color:white;cursor:pointer} 
    button:hover{background:#c0392b} 
    table{width:100%;border-collapse:collapse;margin:30px 0} 
    th{background:#9b59b6;color:white;padding:15px} 
    td{padding:12px;background:#f8f9fa;border-bottom:1px solid #ddd} 
    tr.suspicious{background:#ffcccc !important} 
    .demo a{color:#fff;background:#8e44ad;padding:12px 25px;margin:10px;display:inline-block;border
radius:10px;text-decoration:none;font-weight:bold} 
    .demo a:hover{background:#732d91} 
</style> 
</head> 
<body> 
<div class="container"> 
    <h1>Credit Card Fraud Detection System</h1> 
    <p><b>Enter any 16-digit card number</b></p>
 <form>
   <input type="text" name="cardno" placeholder="e.g. 4111111111111111" value="<?php echo 
htmlspecialchars($card); ?>"> 
        <button type="submit">Check Fraud</button> 
    </form> 
   <div class="demo"> 
        <p><b>Quick Demo Cards (Just Click):</b></p> 
        <a href="?cardno=4234567890123456">Safe Card – Delhi User</a> 
        <a href="?cardno=5555666677778888">Safe Card – Bangalore User</a> 
        <a href="?cardno=4111111111111111">FRAUD – Russia + ₹9.99 Lakh</a> 
        <a href="?cardno=378282246310005">FRAUD – Monaco Casino</a> 
    </div> 
  <?php echo $result_msg; ?> 
  <?php if(!empty($transactions)): ?> 
        <h2>Recent Transactions (<?php echo count($transactions); ?> records)</h2> 
        <table> 
            <tr><th>Date & Time</th><th>Card 
Holder</th><th>Merchant</th><th>Amount</th><th>Location</th></tr> 
            <?php foreach($transactions as $t):  
                $is_suspicious = ($t['amount']>30000 || $t['location']!=$t['home_city']); 
            ?> 
            <tr <?php if($is_suspicious) echo 'class="suspicious"'; ?>> 
                <td><?php echo date('d-m-Y H:i', strtotime($t['trans_date'])); ?></td> 
                <td><?php echo $t['name']; ?> (<?php echo $t['home_city']; ?>)</td>
                  <td><?php echo $t['merchant']; ?></td> 
                <td>₹<?php echo number_format($t['amount'],2); ?></td> 
                <td><?php echo $t['location']; ?></td> 
            </tr> 
            <?php endforeach; ?> 
        </table> 
    <?php endif; ?> 
</div> 
</body> 
  
DEPT OF DS                                                                         2025-26 19 
 
</html> 
<?php $conn->close(); ?>