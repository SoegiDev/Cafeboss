<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title><?= $title ?></title>
<?= $this->endSection() ?>

<?= $this->section('cssScript') ?>
<link rel="stylesheet" href="<?=base_url()?>template/node_modules/select2/dist/css/select2.min.css">
<?= $this->endSection() ?>


<?= $this->section('content') ?>
  <section class="section">
    <div class="section-header">
      <div class="section-header-back">
        <a href="<?=site_url('purchase/purchaseorder')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
      </div>
      <h1>Purchase Order</h1>
    </div>
    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
              <div class="card-header">
                <h4>Purchase Order</h4>
              </div>
              <div class="card-body col-md-12">
                <form id="purchaserequest_form" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row">
                       <div class="col-12 col-md-4 col-lg-4">
                      <div class="mb-3">
                        <label>Ref ID (Generate)</label>
                          <input type="text" class="form-control d-inline-block w-75" placeholder="Ref No" name="ref_no" value="<?= $generate_code ?>" id="ref_no" readonly>
                      </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 col-md-4 col-lg-4">
                          <label>Get Purchase Request No </label>
                          <input type="hidden" name="pr_id" id="pr_id">
                          <input type="hidden" name="now_date" id="now_date" value="<?= getDateNow() ?>">
                          <select class="purchase_request form-control " id="purchase_request" name="purchase_request">
                          </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-4 col-lg-4">
                           <label></label>
                          <div class="form-group">
                            <button type="button" class="create_btn btn btn-lg btn-icon icon-left btn-primary" id="create_btn">
                                <i class="far fa-edit"></i> Purchase Request Create</button>
                          </div>
                        </div>
                    </div>
                    <div class="row">
                      <div class="col-12 col-md-4 col-lg-4">
                          <label>Get Supplier ID </label>
                          <input type="hidden" name="supplier_id" id="supplier_id">
                          <select class="supplier form-control " id="supplier" name="supplier">
                          </select>
                        </div>
                    </div>
                    <div class="row">
                      <div class="col-12 col-md-4 col-lg-4">
                          <label>Remark</label>
                          <textarea name="remark" id="remark" class="form-control"  rows="4" cols="50" placeholder="Remark"></textarea>
                        </div>
                    </div>
                  <div class="row">
                    <div class="card-body table-responsive">
                        <table class="table table-striped table-md" id="myTable">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>SKU</th>
                              <th>Warehouse</th>
                              <th>Item</th>
                              <th>Par Stock</th>
                              <th>SOH</th>
                              <th>Request Qty</th>
                              <th>Units</th>
                              <th>Date</th>
                              <th></th>
                            </tr>
                          </thead>
                          <tbody id="detail_list">
                          </tbody>
                        </table>
                        <div class="pagination-controls float-right">
                            <button type="button" class="prev_btn btn btn-sm btn-icon icon-left btn-primary" id="prev_btn">Prev</button>
                              <span id="page-info"></span>
                            <button type="button" class="next_btn btn btn-sm btn-icon icon-left btn-primary" id="next_btn">Next</button>
                        </div>
                      </div>
                      <input type="hidden" value="<?= base_url()?>" name="baseUrl" id="baseUrl">
                  </div>
                  <div>
                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                  </div>
                </form>
              </div>
            </div>
        </div>
      </div>
    </div>
  </section>
<?= $this->endSection() ?>

<?= $this->section('jsScript') ?>
<script src="<?=base_url()?>template/node_modules/select2/dist/js/select2.full.min.js"></script>
<script src="<?=base_url()?>template/frequently/js/purchaseorder_create.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?= $this->endSection() ?>