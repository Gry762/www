<form id="authForm"  action="/handlers/IF_handler.php" method="post">
<div class="div-grid">
	<label class="label-col" for="u_name">User Name</label>
	<input class="input-col"  type="text" name="user_name" id="u_name" required
>
	<label class="label-col" for="u_email">Email</label>
	<input class="input-col" type="email" name="user_email" id="u_email">

	<label class="label-col" for="u_nick">Nick name</label>
	<input class="input-col" type="text" name="user_address" id="u_nick">


	<label class="label-col" for="u_age">Age</label>
	<input class="input-col" type="number" name="user_age" id="u_age">


	<label class="label-col">Additional info(bio, hobby)</label>
	<textarea class="input-col"></textarea>
</div>
<div class="el-center">
	<p> <input type="checkbox" name="user_terms"> I read &amp; agree with policy and conditions.</p>

</div>


<div class="el-center">
<button class="btn-send" type="submit">Отравить данные</button>
</div>



</form>

<div class="modal" id="modal" hidden>
	<div class="modal_box">
	<h3 class="modalTitle">Result</h3>
	<p class="modalText"></p>
	</div>
</div>
