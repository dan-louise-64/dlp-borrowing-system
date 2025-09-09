<div class="col py-3">
  <h3>Items List</h3>
  <!-- Button trigger modal -->
  <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#itemAddModal">
    <span class="bi bi-plus"></span> Add Item
  </button>


  <?php
  include('items-add.php');
  ?>

  <?php
  include('items-table.php');
  ?>

  <?php
  include('items-view.php');
  ?>
  <?php
  include('items-update.php');
  ?>
  <?php
  include('items-delete.php');
  ?>
</div>