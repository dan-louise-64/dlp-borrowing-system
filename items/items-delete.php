<div class="modal fade" id="itemDeleteModal" tabindex="-1" aria-labelledby="itemDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="itemDeleteModalLabel">Delete Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="item-name">Item Name</label>
              <input type="text" class="form-control" id="item-name" placeholder="Item Name" readonly>
            </div>
            <div class="form-group col-md-6">
              <label for="item-dlp">DLP No.</label>
              <input type="text" class="form-control" id="item-dlp" placeholder="DLP No." readonly>
            </div>
            <div class="form-group col-md-12">
              <label for="item-description">Description</label>
              <textarea class="form-control" rows="5" id="item-description" name="text" readonly></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Delete Item</button>
      </div>
    </div>
  </div>
</div>