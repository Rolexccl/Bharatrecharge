<?php
session_start();

$storageFile = 'storage.json';
$ipStorageFile = 'joined_ips.json';

// Initialize storage files if missing
if (!file_exists($storageFile)) {
    file_put_contents($storageFile, json_encode([]));
}
if (!file_exists($ipStorageFile)) {
    file_put_contents($ipStorageFile, json_encode([]));
}

$claims = json_decode(file_get_contents($storageFile), true);
if (!is_array($claims)) $claims = [];

$joinedIps = json_decode(file_get_contents($ipStorageFile), true);
if (!is_array($joinedIps)) $joinedIps = [];

// Get user IP
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
$userIp = getUserIP();

// Check if user IP already joined
$userHasJoined = in_array($userIp, $joinedIps);

$message = '';
$type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $operator = trim($_POST['operator'] ?? '');
    $state = trim($_POST['state'] ?? '');

    if (!$phone || !$operator || !$state) {
        $message = "⚠ Please fill all fields.";
        $type = 'error';
    } else {
        $today = date('Y-m-d');
        $alreadyClaimed = false;
        foreach ($claims as $claim) {
            if ($claim['phone'] === $phone && $claim['date'] === $today) {
                $alreadyClaimed = true;
                break;
            }
        }

        if ($alreadyClaimed) {
            $message = "❌ You have already claimed this offer today.";
            $type = 'error';
        } else {
            $claims[] = [
                'phone' => $phone,
                'operator' => $operator,
                'state' => $state,
                'date' => $today,
                'time' => date('H:i:s'),
            ];
            file_put_contents($storageFile, json_encode($claims, JSON_PRETTY_PRINT));

            $message = "✅ Success! Your claim for <strong>$operator</strong> with number <strong>$phone</strong> from <strong>$state</strong> has been received and will be processed shortly.";
            $type = 'success';
        }
    }
}

// Handle Ajax call to mark IP as joined
if (isset($_GET['action']) && $_GET['action'] === 'mark_joined') {
    header('Content-Type: application/json');
    if (!$userHasJoined) {
        $joinedIps[] = $userIp;
        file_put_contents($ipStorageFile, json_encode($joinedIps, JSON_PRETTY_PRINT));
    }
    echo json_encode(['status' => 'ok']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Bharat Free Data Claim</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: linear-gradient(135deg, #f0f4ff, #c9d7ff);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 30px 15px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .card {
    max-width: 480px;
    width: 100%;
    padding: 30px 25px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    background: white;
    text-align: center;
  }
  h2 {
    font-weight: 700;
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 20px;
  }
  #msgBox {
    margin-bottom: 20px;
    padding: 12px 18px;
    border-radius: 10px;
    font-weight: 600;
    text-align: left;
  }
  #msgBox.success { background: #d1e7dd; color: #0f5132; }
  #msgBox.error { background: #f8d7da; color: #842029; }
  #msgBox.warning { background: #fff3cd; color: #664d03; }

  .svg-circle {
    width: 60px;
    height: 60px;
    margin: 0 auto 10px auto;
  }
  .svg-circle svg {
    display: block;
    margin: auto;
  }
  #telegramJoinSection {
    text-align: center;
  }
  #telegramJoinSection svg {
    width: 60px;
    height: 60px;
    fill: #0088cc;
    margin-bottom: 15px;
  }
  form {
    text-align: left;
  }
</style>
</head>
<body>

<div class="card">

  <?php if (!$userHasJoined): ?>
  <!-- Telegram Join Section -->
  <div id="telegramJoinSection">
    <!-- Telegram Paper Plane SVG -->
    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
      <path d="M22.5 2.5L1.75 10.5c-.75.25-.75 1.25 0 1.5l5.25 1.5 1.5 5.25c.25.75 1.25.75 1.5 0l7.25-19.25c.25-.75-.75-1.5-1.25-1L3.5 7.5l17-5z"/>
    </svg>
    <button id="btnJoinTelegram" class="btn btn-primary w-100" type="button">
      Join Telegram Group to Unlock Form
    </button>
  </div>
  <?php endif; ?>

  <!-- Hidden form container: includes your circle svg + heading + form -->
  <div id="claimSection" style="display: <?= $userHasJoined ? 'block' : 'none' ?>;">

    <div class="svg-circle" title="Free Data">
      <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#ff5722" viewBox="0 0 16 16">
        <path d="M8 13c.69 0 1.25.56 1.25 1.25S8.69 15.5 8 15.5 6.75 14.94 6.75 14.25 7.31 13 8 13zm0-3c1.933 0 3.5 1.567 3.5 3.5h-1c0-1.38-1.12-2.5-2.5-2.5S5.5 12.12 5.5 13.5h-1C4.5 11.567 6.067 10 8 10zm0-3c3.314 0 6 2.686 6 6h-1c0-2.757-2.243-5-5-5s-5 2.243-5 5H2c0-3.314 2.686-6 6-6z"/>
      </svg>
    </div>

    <h2>Bharat Free Data Claim</h2>
<?php if ($message): ?>
      <div id="msgBox" class="<?= htmlspecialchars($type) ?> mt-3"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST" id="claimForm" novalidate>
      
      <div class="mb-3">
        <label for="operator" class="form-label">Operator</label>
        <select id="operator" name="operator" class="form-select" required>
          <option value="">-- Select Operator --</option>
          <option>Jio</option>
          <option>Airtel</option>
          <option>Vi</option>
          <option>BSNL</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="state" class="form-label">State</label>
        <select id="state" name="state" class="form-select" required>
          <option value="">-- Select State --</option>
          <option>Andhra Pradesh</option>
          <option>Arunachal Pradesh</option>
          <option>Assam</option>
          <option>Bihar</option>
          <option>Chhattisgarh</option>
          <option>Goa</option>
          <option>Gujarat</option>
          <option>Haryana</option>
          <option>Himachal Pradesh</option>
          <option>Jharkhand</option>
          <option>Karnataka</option>
          <option>Kerala</option>
          <option>Madhya Pradesh</option>
          <option>Maharashtra</option>
          <option>Manipur</option>
          <option>Meghalaya</option>
          <option>Mizoram</option>
          <option>Nagaland</option>
          <option>Odisha</option>
          <option>Punjab</option>
          <option>Rajasthan</option>
          <option>Sikkim</option>
          <option>Tamil Nadu</option>
          <option>Telangana</option>
          <option>Tripura</option>
          <option>Uttar Pradesh</option>
          <option>Uttarakhand</option>
          <option>West Bengal</option>
          <option>Delhi</option>
          <option>Jammu and Kashmir</option>
          <option>Ladakh</option>
          <option>Puducherry</option>
          <option>Chandigarh</option>
          <option>Andaman and Nicobar Islands</option>
          <option>Dadra and Nagar Haveli and Daman and Diu</option>
          <option>Lakshadweep</option>
        </select>
      </div>
            <div class="mb-3">
        <label for="phone" class="form-label">Mobile Number</label>
        <input id="phone" name="phone" type="text" class="form-control" placeholder="Enter mobile number" required />
      </div>
      <button type="submit" class="btn btn-success w-100">Claim Now</button>
    </form>

    
  </div>

</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btnJoinTelegram = document.getElementById('btnJoinTelegram');
    if (!btnJoinTelegram) return; // no button means user already joined

    btnJoinTelegram.addEventListener('click', function () {
      // Open telegram group in a new tab
      window.open('https://telegram.me/prime', '_blank');

      // Mark IP as joined via Ajax
      fetch('?action=mark_joined')
        .then(() => {
          // Hide join section
          document.getElementById('telegramJoinSection').style.display = 'none';
          // Show form section
          document.getElementById('claimSection').style.display = 'block';
        })
        .catch(() => {
          alert('Failed to mark join. Please try again.');
        });
    });
  });
</script>

</body>
</html>
