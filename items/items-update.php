<div class="modal fade" id="itemUpdateModal" tabindex="-1" aria-labelledby="itemUpdateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="itemUpdateModalLabel">Update Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="./api/update_items.php" method="post">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="item-name">Item Name</label>
              <input type="text" class="form-control" id="item-name" value="" placeholder="Item Name">
            </div>
            <div class="form-group col-md-6">
              <label for="item-dlp">DLP No.</label>
              <input type="text" class="form-control" id="item-dlp" value="" placeholder="DLP No.">
            </div>
            <div class="form-group col-md-12">
              <label for="item-description">Description</label>
              <textarea class="form-control" rows="2" id="item-description" value="" name="text"></textarea>
            </div>
            <div class="form-group col-md-6">
              <label for="item-dlp">Availability</label>
              <select class="form-select" aria-label="Set Availability" value="AMOGUS">
                <option>Set Availability</option>
                <option value="Available">Available</option>
                <option value="Not Available">Not Available</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Update Item</button>
      </div>
    </div>
  </div>
</div>