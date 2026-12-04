<?php
/* Smarty version 4.5.3, created on 2026-01-21 22:45:41
  from '/var/www/dev.whmcsmod.com/templates/lagom2/knowledgebasearticle.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69715715e96634_54394030',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '68c4131ac592631a47d2324d647457dacf1209fb' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/knowledgebasearticle.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69715715e96634_54394030 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/dev.whmcsmod.com/vendor/smarty/smarty/libs/plugins/modifier.truncate.php','function'=>'smarty_modifier_truncate',),));
if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value])) && file_exists($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['fullPath'])) {?>
    <?php $_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['fullPath'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
} else { ?>   
    <div class="article panel panel-default">
        <div class="panel-body">
            <?php if ($_smarty_tpl->tpl_vars['kbarticle']->value['editLink']) {?>
                <div class="article-title">   
                    <a href="<?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['editLink'];?>
" class="btn btn-default m-l-a">
                        <?php echo $_smarty_tpl->tpl_vars['LANG']->value['edit'];?>

                    </a>
                </div>
            <?php }?>
            <?php if ($_smarty_tpl->tpl_vars['kbarticle']->value['voted']) {?>
                <?php ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"knowledgebaseArticleRatingThanks"),$_smarty_tpl ) );
$_prefixVariable1=ob_get_clean();
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/alert.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('type'=>"success alert-bordered-left",'msg'=>$_prefixVariable1,'textcenter'=>true), 0, true);
?>
            <?php }?>
            <div class="article-content">
                <?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['text'];?>

            </div>
        </div>
    </div>
    <div class="article-rate panel panel-default">
        <div class="panel-body">
            <form action="<?php ob_start();
echo $_smarty_tpl->tpl_vars['kbarticle']->value['id'];
$_prefixVariable2 = ob_get_clean();
ob_start();
echo $_smarty_tpl->tpl_vars['kbarticle']->value['urlfriendlytitle'];
$_prefixVariable3 = ob_get_clean();
echo routePath('knowledgebase-article-view',$_prefixVariable2,$_prefixVariable3);?>
" method="post">
                <input type="hidden" name="useful" value="vote">
                <div class="text">
                    <?php if ($_smarty_tpl->tpl_vars['kbarticle']->value['voted']) {
echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebaserating'];
} else {
echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebasehelpful'];
}?>
                    <span><i class="ls ls-heart"></i> <?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['useful'];?>
 <?php echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebaseratingtext'];?>
 (<?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['votes'];?>
 <?php echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebasevotes'];?>
)</span>
                </div>
                <div>
                <?php if (!$_smarty_tpl->tpl_vars['kbarticle']->value['voted']) {?>
                    <button type="submit" name="vote" value="yes" class="btn btn-primary-faded"><i class="ls ls-like"></i> <?php echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebaseyes'];?>
</button>
                    <button type="submit" name="vote" value="no" class="btn btn-primary-faded"><i class="ls ls-dislike"></i> <?php echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebaseno'];?>
</button>
                <?php }?>
                </div>
            </form>
        </div>
    </div>
    <?php if ($_smarty_tpl->tpl_vars['kbarticles']->value) {?>
        <div class="section">
            <div class="section-header">
                <h2 class="section-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['knowledgebasepopular'];?>
</h2>
            </div>
            <div class="section-body">
                <div class="list-group">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['kbarticles']->value, 'kbarticle');
$_smarty_tpl->tpl_vars['kbarticle']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['kbarticle']->value) {
$_smarty_tpl->tpl_vars['kbarticle']->do_else = false;
?>
                        <a class="list-group-item has-icon" href="<?php ob_start();
echo $_smarty_tpl->tpl_vars['kbarticle']->value['id'];
$_prefixVariable4 = ob_get_clean();
ob_start();
echo $_smarty_tpl->tpl_vars['kbarticle']->value['urlfriendlytitle'];
$_prefixVariable5 = ob_get_clean();
echo routePath('knowledgebase-article-view',$_prefixVariable4,$_prefixVariable5);?>
">
                            <i class="list-group-item-icon lm lm-file"></i>
                            <div class="list-group-item-body">
                                <div class="list-group-item-heading"><?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['title'];
if ($_smarty_tpl->tpl_vars['kbarticle']->value['editLink']) {?> <button data-lagom-href="<?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['editLink'];?>
" class="btn btn-xs btn-default"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['edit'];?>
</button><?php }?></div>
                                <?php if ($_smarty_tpl->tpl_vars['kbarticle']->value['article']) {?><p class="list-group-item-text"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['kbarticle']->value['article'],100,"...");?>
</p><?php }?>
                            </div>
                        </a>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            </div>
        </div>
    <?php }
}?>    <?php }
}
