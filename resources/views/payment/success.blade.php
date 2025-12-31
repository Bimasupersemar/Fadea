<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran Berhasil</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
body {
  margin: 0;
  font-family: "Inter", sans-serif;
  background: linear-gradient(175deg,#7f58ff,#6709e1,#e056fd);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px;
  box-sizing: border-box;
}

.card {
  background: white;
  width: 90%;
  padding: 70px;
  border-radius: 22px;
  text-align: center;
  box-shadow: 0 10px 25px rgba(0,0,0,.15);
}

.check-wrapper {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  margin: 0 auto;
  background: #d1fae5;
  display: flex;
  justify-content: center;
  align-items: center;
  animation: scaleIn .6s ease-out forwards;
}

@keyframes scaleIn {
  0% { transform: scale(0.2); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}

.check-wrapper i {
  color: #16a34a;
  font-size: 44px;
}

.title {
  color: #111;
  font-size: 22px;
  font-weight: 700;
  margin-top: 20px;
}

.desc {
  color: #555;
  font-size: 15px;
  margin-top: 5px;
}

.footer-text {
  margin-top: 15px;
  font-size: 13px;
  color: #777;
}

.countdown-text {
  font-size: 14px;
  color: #5e008d;
  margin-top: 12px;
  animation: pulse 1s cubic-bezier(.68,-0.55,.27,1.55) infinite;
  display: inline-block;
  font-weight: 500;
  opacity: .85;
}

@keyframes pulse {
  0% { transform: scale(1); opacity: .6; }
  50% { transform: scale(1.15); opacity: 1; }
  100% { transform: scale(1); opacity: .6; }
}
</style>
</head>

<body>

<div class="card">
  <div class="check-wrapper">
    <i class="fa-solid fa-check"></i>
  </div>

  <div class="title">Pembayaran Berhasil</div>
  <div class="desc">Terima kasih! Pesanan kamu sedang diproses.</div>
</div>
<script>
const waLink = @json($waLink ?? null);

// 🧹 bersihin localStorage apapun hasilnya
localStorage.removeItem("pendingPayment");
localStorage.removeItem("directOrder");

if (waLink) {
    setTimeout(() => {
        window.location.href = waLink;
    }, 1500);
}
</script>





</body>
</html>     
