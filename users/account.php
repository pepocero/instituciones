<?php
// This is a user-facing page
/*
UserSpice
An Open Source PHP User Management System
by the UserSpice Team at http://UserSpice.com

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/
require_once '../users/init.php';
if (!securePage(Server::get('PHP_SELF'))) {
  die();
}

require_once $abs_us_root . $us_url_root . 'users/includes/template/prep.php';
$hooks = getMyHooks();
if ($hooks['bottom'] == []) {
  $resize = [];
} else {
  $resize = [];
}
includeHook($hooks, 'pre');

if (!empty($_POST['uncloak'])) {
  logger($user->data()->id, 'Cloaking', 'Attempting Uncloak');
  if (isset($_SESSION['cloak_to'])) {
    $to = $_SESSION['cloak_to'];
    $from = $_SESSION['cloak_from'];
    unset($_SESSION['cloak_to']);
    $_SESSION[Config::get('session/session_name')] = $_SESSION['cloak_from'];
    unset($_SESSION['cloak_from']);
    logger($from, 'Cloaking', 'uncloaked from ' . $to);
    $cloakHook =  getMyHooks(['page' => 'cloakEnd']);
    includeHook($cloakHook, 'body');
    usSuccess("You are now you");
    Redirect::to($us_url_root . 'users/admin.php?view=users');
  } else {
    usError("Something went wrong. Please login again");
    Redirect::to($us_url_root . 'users/logout.php');
  }
}

$grav = fetchProfilePicture($user->data()->id);
$raw = date_parse($user->data()->join_date);
$signupdate = $raw['month'] . '/' . $raw['year'];
if ($hooks['bottom'] == []) { //no plugin hooks present
  $resize = [
    'cardClass' => 'col-md-4 offset-md-4',
    'nameSize' => 'style="font-size:3em;"',
    'sinceSize' => 'style="font-size:2.25em;"',
  ];
} else {
  $resize = [
    'cardClass' => 'col-md-3',
    'nameSize' => '',
    'sinceSize' => '',
  ];
}
?>
<style>
.account-card {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
  border: 1px solid rgba(71, 85, 105, 0.12);
  box-shadow: 0 4px 20px rgba(71, 85, 105, 0.08), 0 1px 3px rgba(0,0,0,0.04);
  border-radius: 1rem;
  overflow: hidden;
}
.account-card .account-avatar-wrap {
  background: linear-gradient(to bottom, rgba(71, 85, 105, 0.06), transparent);
  padding: 2rem 1.5rem 1.5rem;
  text-align: center;
  border-bottom: 1px solid rgba(71, 85, 105, 0.08);
}
.account-card .account-avatar {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #fff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.account-card .account-name {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin: 1rem 0 0.2rem 0;
  letter-spacing: 0.01em;
}
.account-card .account-username {
  color: #64748b;
  font-size: 1rem;
  font-weight: 500;
}
.account-card .account-body {
  padding: 1.5rem;
}
.account-card .account-btn {
  display: block;
  width: 100%;
  padding: 0.6rem 1rem;
  margin-bottom: 0.5rem;
  text-align: center;
  font-weight: 600;
  border-radius: 0.5rem;
  transition: all 0.2s ease;
}
.account-card .account-btn:hover { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.account-card .account-since {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid rgba(71, 85, 105, 0.1);
  color: #64748b;
  font-size: 0.875rem;
}
</style>

<div class="container py-4">
  <div class="row">
    <div class="col-12 <?= $resize['cardClass'] ?> mb-4">
      <div class="card account-card" style="width:100%">
        <div class="account-avatar-wrap">
          <img src="<?= $grav; ?>" alt="profile thumbnail" class="profile-replacer account-avatar">
          <p class="account-name" <?= $resize['nameSize'] ?> id="fname"><?= $user->data()->fname . ' ' . $user->data()->lname; ?></p>
          <p class="account-username">@<?= $user->data()->username ?></p>
        </div>
        <div class="account-body">
          <a href="<?= $us_url_root ?>users/user_settings.php" class="btn btn-primary account-btn"><?= lang('ACCT_EDIT'); ?></a>
          <?php if($settings->passkeys > 0){ ?>
            <a href="<?= $us_url_root ?>users/passkeys.php" class="btn btn-outline-primary account-btn"><?= lang('PASSKEYS_MANAGE_TITLE'); ?></a>
          <?php } ?>
          <?php if(isset($settings->totp) && $settings->totp > 0){ ?>
            <a href="<?= $us_url_root ?>users/totp_management.php" class="btn btn-outline-primary account-btn"><?= lang('ACCT_2FA'); ?></a>
          <?php } ?>

          <?php if (isset($_SESSION['cloak_to'])) { ?>
            <form class="mt-2" action="" method="post">
              <input type="hidden" name="uncloak" value="Uncloak!">
              <button class="btn btn-danger account-btn" type="submit">Uncloak</button>
            </form>
          <?php } ?>
          <?php includeHook($hooks, 'body'); ?>
          <div class="account-since" <?= $resize['sinceSize'] ?>><?= lang('ACCT_SINCE'); ?>: <?= $signupdate; ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-9">
      <?php
      includeHook($hooks, 'bottom');
      ?>
    </div>
  </div>
</div>

<?php require_once $abs_us_root . $us_url_root . 'users/includes/html_footer.php'; ?>