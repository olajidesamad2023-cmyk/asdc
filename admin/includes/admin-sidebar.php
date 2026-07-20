<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<div class="admin-sidebar" id="adminSidebar">
  <div class="admin-logo"><span class="mark">AS</span> ASDC Admin</div>
  <nav class="admin-nav">
    <a href="index.php" class="<?= $cur==='index.php'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="leads.php" class="<?= in_array($cur,['leads.php','lead-view.php'])?'active':'' ?>"><i class="fa-solid fa-inbox"></i> Leads &amp; Messages</a>
    <a href="portfolio.php" class="<?= in_array($cur,['portfolio.php','portfolio-form.php'])?'active':'' ?>"><i class="fa-solid fa-briefcase"></i> Portfolio</a>
    <a href="services.php" class="<?= in_array($cur,['services.php','services-form.php'])?'active':'' ?>"><i class="fa-solid fa-layer-group"></i> Services</a>
    <a href="testimonials.php" class="<?= in_array($cur,['testimonials.php','testimonials-form.php'])?'active':'' ?>"><i class="fa-solid fa-comment-dots"></i> Testimonials</a>
    <a href="blog.php" class="<?= in_array($cur,['blog.php','blog-form.php'])?'active':'' ?>"><i class="fa-solid fa-newspaper"></i> Blog Posts</a>
    <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Site</a>
    <a href="logout.php" style="margin-top:14px;border-top:1px solid rgba(255,255,255,.1);padding-top:16px;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </nav>
</div>
