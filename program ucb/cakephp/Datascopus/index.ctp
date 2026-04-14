<div class="container">
    <h2><?php echo __('Data Scopus Jurnal'); ?></h2>
    <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" style="border: 1px solid #ddd;">
        <thead style="background-color: #34495e;color: white;">
            <tr>
                <th><?php echo $this->Paginator->sort('id'); ?></th>
                <th><?php echo $this->Paginator->sort('scopus_identifier'); ?></th>
                <th><?php echo $this->Paginator->sort('author_id'); ?></th>
                <th><?php echo $this->Paginator->sort('fullname'); ?></th>
                <th><?php echo $this->Paginator->sort('title'); ?></th>
                <th><?php echo $this->Paginator->sort('prodi'); ?></th>
                <th><?php echo $this->Paginator->sort('aggregationType'); ?></th>
                <th><?php echo $this->Paginator->sort('quartile'); ?></th>
                <!--<th class="actions"><?php // echo __('Actions'); ?></th>-->
            </tr>
        </thead>
        <tbody>
            <?php $n=1; foreach ($akms as $akm): ?>
                <tr>
                    <td><?php echo $n++; ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['scopus_identifier']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['author_id']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['fullname']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['title']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['prodi']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['aggregationType']); ?>&nbsp;</td>
                    <td><?php echo h($akm['Datascopus']['quartile']); ?>&nbsp;</td>
<!--                    <td class="actions">
                        <a href="<?php echo $this->request->webroot; ?>Datascopus/download/<?php echo $ptkl['Datascopus']['idunix']; ?>/<?php echo $ptkl['Ptkl']['id']; ?>"  class="btn btn-warning btn-sm glyphicon glyphicon-pencil"></a>
                        <a href="<?php echo $this->request->webroot; ?>Datascopus/cetak/<?php echo $lamperlor['Datascopus']['id']; ?>"  class="btn btn-info btn-sm glyphicon glyphicon-print"></a>
                        <?php echo $this->Form->postLink(__(''), array('action' => 'delete', $lamperlor['Datascopus']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $lamperlor['Lamperlor']['id']), 'class' => 'btn btn-danger btn-sm glyphicon glyphicon-trash')); ?>
                    </td>-->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p class="text-muted">
        <?php
        echo $this->Paginator->counter(array(
            'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
        ));
        ?>	</p>
    <ul class="pagination">
        <?php
        echo $this->Paginator->prev(__('prev'), array('tag' => 'li'), null, array('tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'a'));
        echo $this->Paginator->numbers(array('separator' => '', 'currentTag' => 'a', 'currentClass' => 'active', 'tag' => 'li', 'first' => 1));
        echo $this->Paginator->next(__('next'), array('tag' => 'li', 'currentClass' => 'disabled'), null, array('tag' => 'li', 'class' => 'disabled', 'disabledTag' => 'a'));
        ?>
    </ul>
</div>
