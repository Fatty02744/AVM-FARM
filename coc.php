
                        <br>
                        <br>

    <form method="POST" action="cocupdate.php">
                 <input type="hidden" name="id" class="span2" value="<?php echo $_GET['id'];?>"/>

<?php if  ($_GET['c']==1){
  echo '<div class="form-group has-feedback">
          <label>Competent for COC1?</label>
                <select name="coc1"  class="" required>

                   <option value="1">Yes</option>
                  <option value="0">No</option>
                  </select>
            <div class="help-block with-errors"></div>
        </div> <input type="hidden" name="c" class="span2" value="1"/>
';
}elseif($_GET['c']==2){
  echo '<div class="form-group has-feedback">
          <label>Competent for COC2?</label>
                <select name="coc2"  class="" required>

                   <option value="1">Yes</option>
                  <option value="0">No</option>
                  </select>
            <div class="help-block with-errors"></div>
        </div>        </div> <input type="hidden" name="c" class="span2" value="2"/>
';
}elseif($_GET['c']==3){
  echo '<div class="form-group has-feedback">
          <label>Competent for COC3?</label>
                <select name="coc3"  class="" required>

                   <option value="1">Yes</option>
                  <option value="0">No</option>
                  </select>
            <div class="help-block with-errors"></div>
        </div>        </div> <input type="hidden" name="c" class="span2" value="3"/>
';
}elseif($_GET['c']==4){
  echo '<div class="form-group has-feedback">
          <label>Competent for COC4?</label>
                <select name="coc4"  class="" required>

                   <option value="1">Yes</option>
                  <option value="0">No</option>
                  </select>
            <div class="help-block with-errors"></div>
        </div>        </div> <input type="hidden" name="c" class="span2" value="4"/>
';
}
?>

                      <button type="submit" class="btn btn-primary">Update</button>
                    </form>
