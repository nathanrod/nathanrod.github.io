<?php

$html .= '
<div>
<form action="addonmodules.php?module=onlinenet&action=abuse" method="POST">
  <div class="form-group">
    <label>Answer:</label>
    <textarea rows="10" class="form-control" id="answer" name="answer" required placeholder="Answer that will be sent to the abuse reporter"></textarea>
  </div>
  <div class="form-group">
    <label for="pwd">Solution:</label>
    <textarea rows="10" class="form-control" id="solution" name="solution" required placeholder="Description of the solution"></textarea>
  </div>
  <input type="hidden" name="abuseId" value="' . $_POST['abuseId'] . '">
  <input type="submit" class="btn btn-success" value="Submit">
</form>
</div>
';
