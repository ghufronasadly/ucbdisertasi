<?php echo $this->Html->css('../datatable/jquery.dataTables'); ?>
<?php echo $this->Html->script('../datatable/jquery-1.9.1.min'); ?>
<?php echo $this->Html->script('../datatable/jquery.dataTables'); ?>
<script>
    $(document).ready(function() {
        var table = $('#example').DataTable();
        fixedColumns: true
    });
</script>
<div class="users index">
    <h2><?php echo __('Users'); ?></h2>
    <a href="<?php echo $this->webroot;?>users/add" class="btn btn-success btn-sm">Tambah User</a><br><br>
    <table id="example" class="table table-striped table-hover ">
        <thead style="background-color: #34495e;color: white;">
            <tr>
                <th>id</th>
                <th>username</th>
                <th>nama</th>
                <th>Grup</th>
                <th>password</th>
                <th>modified</th>
                <th class="actions"><?php echo __('Actions'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $n=1; foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $n++; ?>&nbsp;</td>
                    <td><?php echo h($user['User']['username']); ?>&nbsp;</td>
                    <td><?php echo h($user['User']['nama']); ?>&nbsp;</td>
                    <td><?php echo h($user['Group']['name']); ?>&nbsp;</td>
                    <td><?php echo h($user['User']['password']); ?>&nbsp;</td>
                    <td><?php echo h($user['User']['modified']); ?>&nbsp;</td>
                    <td class="actions">
                        <?php // echo $this->Html->link(__('View'), array('action' => 'view', $user['User']['id'])); ?>
                        <?php echo $this->Html->link('Edit', array('action' => 'edit', $user['User']['id']), array('class' => 'btn btn-warning btn-xs')); ?>
                        <?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $user['User']['id']), array('class' => 'btn btn-danger btn-xs', 'escape' => false), __('Are you sure you want to delete # %s?', $user['User']['id'])); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <br>
<!--    <p>
        <?php
//        echo $this->Paginator->counter(array(
//            'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
//        ));
        ?>	</p>
    <ul class="pagination">
        <?php
//        echo $this->Paginator->prev(__('prev'), array('tag' => 'li'), null, array('tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'a'));
//        echo $this->Paginator->numbers(array('separator' => '', 'currentTag' => 'a', 'currentClass' => 'active', 'tag' => 'li', 'first' => 1));
//        echo $this->Paginator->next(__('next'), array('tag' => 'li', 'currentClass' => 'disabled'), null, array('tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'a'));
        ?>
    </ul>-->
</div>
