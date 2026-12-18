<?php require_once './includes/header.php'; ?>

<form action="/handlers/IF_handler.php" method="post">
<label>Name
<input type="text" name="user_name" required maxlength="50">
</label><br>
<button type="submit">Send</button>
</form>


<? include './includes/footer.php'; ?>
