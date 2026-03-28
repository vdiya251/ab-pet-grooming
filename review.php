<?php include "includes/header.php"; ?>
<?php include "includes/db.php"; ?>

<div class="container" style="padding:40px 0;">
  <h2>Customer Reviews</h2>

  <?php if(isset($_GET["success"])): ?>
    <p style="color:green;font-weight:700;">Thanks! Your review is submitted for approval.</p>
  <?php endif; ?>

  <?php if(isset($_GET["err"])): ?>
    <p style="color:red;font-weight:700;">Please fill all fields correctly.</p>
  <?php endif; ?>

  <!-- Review Form -->
  <form action="review-submit.php" method="POST" style="max-width:500px;margin:20px 0;">
    <input name="name" placeholder="Your Name" required style="width:100%;padding:10px;margin-bottom:10px;">
    
    <select name="rating" required style="width:100%;padding:10px;margin-bottom:10px;">
      <option value="">Select Rating</option>
      <option value="5">★★★★★ (5)</option>
      <option value="4">★★★★ (4)</option>
      <option value="3">★★★ (3)</option>
      <option value="2">★★ (2)</option>
      <option value="1">★ (1)</option>
    </select>

    <textarea name="message" placeholder="Write your review..." required style="width:100%;padding:10px;height:110px;"></textarea>

    <button type="submit" style="margin-top:10px;padding:10px 16px;cursor:pointer;">Submit Review</button>
  </form>

  <hr style="margin:30px 0;">

  <!-- Show only ACCEPTED reviews (MAX 7) -->
  <h3>What people say</h3>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;margin-top:14px;">
    <?php
      $q = $conn->query("SELECT name, rating, message, created_at 
                         FROM reviews 
                         WHERE status='accepted' 
                         ORDER BY created_at DESC 
                         LIMIT 7");
      while($r = $q->fetch_assoc()):
    ?>
      <div style="background:#fff;padding:14px;border-radius:14px;box-shadow:0 10px 22px rgba(0,0,0,0.07);">
        <div style="font-weight:900;"><?php echo htmlspecialchars($r["name"]); ?></div>
        <div style="color:#ff9800;font-weight:900;">
          <?php echo str_repeat("★", (int)$r["rating"]) . str_repeat("☆", 5-(int)$r["rating"]); ?>
        </div>
        <p style="margin:8px 0 0;opacity:0.8;">
          <?php echo nl2br(htmlspecialchars($r["message"])); ?>
        </p>
      </div>
    <?php endwhile; ?>
  </div>

</div>

<?php include "includes/footer.php"; ?>