<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6"> <h1><?=$meta_title?></h1> </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active">Settings</li>
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div><!-- /.container-fluid -->
</section>

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
                  <a class="btn btn-primary btn-sm float-right" href="<?=base_url('settings/blog')?>">List</a>
               </div>
               <div><?php //echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');;?>
                  </div>
               <?php endif; ?>
               <?php if($this->session->flashdata('warning')):?>
                  <div class="alert alert-warning">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('warning');;?>
                  </div>
               <?php endif; ?>
               <?php echo form_open_multipart("settings/blog_add");?>
               <div class="card-body">
                  
                     <div class="form-group">
                        <label for="title">Title</label>
                        <input class="form-control" type="text" id="title" name="title" value="<?php echo set_value('title', isset($blog->title) ? $blog->title : ''); ?>" required>
                        <div class="muted"><?php echo form_error('title'); ?></div>
                    </div>

                    <div class="form-group">
                        <label for="slug">Slug (optional - auto generated from title if empty)</label>
                        <input class="form-control" type="text" id="slug" name="slug" value="<?php echo set_value('slug', isset($blog->slug) ? $blog->slug : ''); ?>">
                        <div class="muted"><?php echo form_error('slug'); ?></div>
                    </div>

                    

                    <div class="form-group">
                        <label for="short_description">Short Description</label>
                        <textarea id="short_description" name="short_description" rows="3" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:10px;box-sizing:border-box;"><?php echo set_value('short_description', isset($blog->short_description) ? $blog->short_description : ''); ?></textarea>
                        <div class="muted"><?php echo form_error('short_description'); ?></div>
                    </div>

                    <div class="form-group">
                        <label for="content">Content</label>
                        <div id="blog-editor-toolbar" style="border:1px solid #d1d5db;border-bottom:0;border-radius:6px 6px 0 0;padding:8px;background:#f9fafb;">
                            <button type="button" class="btn" data-cmd="bold" style="padding:6px 10px;margin-right:6px;">B</button>
                            <button type="button" class="btn" data-cmd="italic" style="padding:6px 10px;margin-right:6px;"><i>I</i></button>
                            <button type="button" class="btn" data-cmd="underline" style="padding:6px 10px;margin-right:6px;"><u>U</u></button>
                            <button type="button" class="btn" data-cmd="insertUnorderedList" style="padding:6px 10px;margin-right:6px;">UL</button>
                            <button type="button" class="btn" data-cmd="insertOrderedList" style="padding:6px 10px;margin-right:6px;">OL</button>
                            <button type="button" class="btn" id="add-link-btn" style="padding:6px 10px;">Link</button>
                        </div>
                        <div id="content_editor" contenteditable="true" style="min-height:260px;border:1px solid #d1d5db;border-radius:0 0 6px 6px;padding:10px;background:#fff;overflow:auto;"><?php echo set_value('content', isset($blog->content) ? $blog->content : ''); ?></div>
                        <textarea id="content" name="content" rows="10" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:10px;box-sizing:border-box;" required><?php echo set_value('content', isset($blog->content) ? $blog->content : ''); ?></textarea>
                        <div class="muted"><?php echo form_error('content'); ?></div>
                    </div>

                    <div class="form-group">
                        <label for="featured_image_file">Upload Featured Image</label>
                        <input class="form-control" type="file" id="featured_image_file" name="featured_image_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                        <div class="muted">Allowed: jpg, jpeg, png, gif, webp. Max: 4MB.</div>
                        <?php if (!empty($blog) && !empty($blog->featured_image)): ?>
                            <div style="margin-top:10px;">
                                <img src="<?php echo base_url($blog->featured_image); ?>" alt="Current featured image" style="max-width:180px;height:auto;border-radius:6px;border:1px solid #d1d5db;">
                                <div class="muted" style="margin-top:4px;">Current image</div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <?php $selectedStatus = set_value('status', isset($blog->status) ? $blog->status : 'draft'); ?>
                        <select id="status" name="status" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:10px;box-sizing:border-box;">
                            <option value="draft" <?php echo $selectedStatus === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $selectedStatus === 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                        <div class="muted"><?php echo form_error('status'); ?></div>
                    </div>

                    <!-- <div class="form-group">
                        <label for="published_at">Published At (YYYY-MM-DD HH:MM:SS)</label>
                        <input class="form-control" type="text" id="published_at" name="published_at" value="<?php echo set_value('published_at', isset($blog->published_at) ? $blog->published_at : ''); ?>">
                        <div class="muted"><?php echo form_error('published_at'); ?></div>
                    </div> -->
                            <hr>
                    <div class="form-group">
                        <label for="meta_title">Meta Title</label>
                        <input class="form-control" type="text" id="meta_title" name="meta_title" value="<?php echo set_value('meta_title', isset($blog->meta_title) ? $blog->meta_title : ''); ?>">
                        <div class="muted"><?php echo form_error('meta_title'); ?></div>
                    </div>

                    <div class="form-group">
                        <label for="meta_description">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:10px;box-sizing:border-box;"><?php echo set_value('meta_description', isset($blog->meta_description) ? $blog->meta_description : ''); ?></textarea>
                        <div class="muted"><?php echo form_error('meta_description'); ?></div>
                    </div>

                    <div class="form-group">
                        <label for="meta_tags">Meta Tags (comma separated)</label>
                        <input class="form-control" type="text" id="meta_tags" name="meta_tags" value="<?php echo set_value('meta_tags', isset($blog->meta_tags) ? $blog->meta_tags : ''); ?>">
                        <div class="muted"><?php echo form_error('meta_tags'); ?></div>
                    </div> 
               </div>
               
               <div class="card-footer">
                     <?php echo form_submit('submit', 'Save', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var textarea = document.getElementById('content');
        var editor = document.getElementById('content_editor');
        var toolbar = document.getElementById('blog-editor-toolbar');
        if (!textarea || !editor || !toolbar) {
            return;
        }

        // Keep textarea for backend submit, but use contenteditable as visual editor.
        textarea.style.display = 'none';

        function syncEditorToTextarea() {
            textarea.value = editor.innerHTML;
        }
        function syncTextareaToEditor() {
            editor.innerHTML = textarea.value;
        }

        syncTextareaToEditor();

        toolbar.querySelectorAll('button[data-cmd]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var cmd = btn.getAttribute('data-cmd');
                document.execCommand(cmd, false, null);
                syncEditorToTextarea();
                editor.focus();
            });
        });

        var linkBtn = document.getElementById('add-link-btn');
        if (linkBtn) {
            linkBtn.addEventListener('click', function () {
                var url = window.prompt('Enter URL (https://...)');
                if (url) {
                    document.execCommand('createLink', false, url);
                    syncEditorToTextarea();
                    editor.focus();
                }
            });
        }

        editor.addEventListener('input', syncEditorToTextarea);
        var form = textarea.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                syncEditorToTextarea();
            });
        }
    });
</script>
</section>