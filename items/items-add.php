  <!-- Modal -->
  <div class="modal fade" id="itemAddModal" tabindex="-1" aria-labelledby="itemAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="itemAddModalLabel">Add New Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="./api/insert_items.php" method="post">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="item-name">Item Name</label>
                <input type="text" class="form-control" id="item-add-name" name="itemName" placeholder="Item Name">
              </div>
              <div class="form-group col-md-6">
                <label for="item-dlp">DLP No.</label>
                <input type="text" class="form-control" id="item-add-dlp" name="itemDLP" placeholder="DLP No.">
              </div>
            </div>

            <div class="form-group col-md-12">
              <label for="item-description">Description (Optional)</label>
              <textarea class="form-control" rows="5" id="item-add-description" name="itemDescription"></textarea>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <input type="submit" class="btn btn-success" value="Submit">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>