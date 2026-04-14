<div class="row">
    <div class="col-lg-4 col-sm-4"></div>
    <div class="col-lg-4 col-sm-4" style="background: white;padding-bottom: 14px;">
        <br>
        <br>
        <h1><strong>Sistem Pemilihan Bidang Penelitian</strong></h1>
        <br>
        <br>
        <?php echo $this->Form->create('User', array('url' => 'login')); ?>
        <?php echo $this->Form->input('username', array('class' => 'form-control')); ?>
        <?php echo $this->Form->input('password', array('class' => 'form-control')); ?>
        <br><?php echo $this->Form->button('Login Admin', array('type' => 'submit', 'class' => 'btn btn-success')); ?>
        <?php echo $this->Form->end(); ?>
    </div>
</div>
<div class="col-lg-4 col-sm-4"></div>