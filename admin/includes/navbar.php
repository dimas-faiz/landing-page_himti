<header class="topbar"><div><h1><?=e($pageTitle)?></h1><p>Kelola konten website HIMTI UNDIRA</p></div>
<div class="topbar-right"><div class="avatar"><?=e(mb_strtoupper(mb_substr($admin['full_name']??'A',0,1)))?></div><div class="user-meta"><b><?=e($admin['full_name']??'Administrator')?></b><small><?=e(str_replace('_',' ',$admin['role']??''))?></small></div>
<form method="POST" action="<?=e(app_url('admin/logout.php'))?>"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="btn outline small">Keluar</button></form></div></header>
