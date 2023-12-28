<?php
/* @var array $projects*/
foreach ($projects as $project):
$additional_thumbnail_url = get_field('additional_project_thumbnail', $project->ID);

?>
                       <div class="col-3 project-card offers-card">
                           <a href="<?= get_permalink($project) ?>" class="project-link">
                               <img src="<?= get_the_post_thumbnail_url($project) ?>" alt="" class="main-thumbnail">
                               <?php if ($additional_thumbnail_url) : ?>
                                   <img src="<?= $additional_thumbnail_url ?>" alt="" class="additional-thumbnail">
                               <?php endif; ?>
                               <span class="details-text">Подробнее</span>
                           </a>
                       </div>

        	       <?php endforeach;?>