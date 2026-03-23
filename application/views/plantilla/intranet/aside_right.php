<aside id="rightbar">
   <div role="tabpanel">                       
      <ul class="nav nav-tabs" role="tablist">
           <li role="presentation" class="active">
              <a href="#users" aria-controls="users" role="tab" data-toggle="tab">
                <i class="fa fa-users"></i>
              </a>
           </li>
           <li role="presentation">
              <a href="#history" aria-controls="history" role="tab" data-toggle="tab">
                <i class="fa fa-clock-o"></i>
              </a>
           </li>
            <li role="presentation">
                <a href="#friends" aria-controls="friends" role="tab" data-toggle="tab">
                    <i class="fa fa-heart"></i>
                </a>
            </li>
            <li role="presentation">
                <a href="#settings" aria-controls="settings" role="tab" data-toggle="tab">
                    <i class="fa fa-cog"></i>
                </a>
            </li>
       </ul>                      
       <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="users">
                <h6><strong>Online</strong> Users</h6>
                <ul>
                   <li class="online">
                     <div class="media">
                          <a class="pull-left thumb thumb-sm" href="#">
                              <img class="media-object img-circle" src="<?php echo $this->config->base_url(); ?>resources/images/avatar.png" alt>
                           </a>
                           <div class="media-body">
                              <span class="media-heading">Ing. Imrich <strong>Kamarel</strong></span>
                              <small><i class="fa fa-map-marker"></i> Ulaanbaatar, Mongolia</small>
                              <span class="badge badge-outline status"></span>
                           </div>
                       </div>
                    </li>
                </ul>
                <h6><strong>Offline</strong> Users</h6>
                <ul>
                   <li class="offline">
                     <div class="media">
                        <a class="pull-left thumb thumb-sm" href="#">
                         <img class="media-object img-circle" src="<?php echo $this->config->base_url(); ?>resources/images/avatar.png" alt>
                        </a>
                        <div class="media-body">
                            <span class="media-heading">Dell <strong>MacApple</strong></span>
                            <small><i class="fa fa-map-marker"></i> Paris, France</small>
                            <span class="badge badge-outline status"></span>
                        </div>
                      </div>
                    </li>
                 </ul>
            </div>
            <div role="tabpanel" class="tab-pane" id="history">
                <h6><strong>Chat</strong> History</h6>
                <ul>
                   <li class="online">
                      <div class="media">
                        <a class="pull-left thumb thumb-sm" href="#">
                          <img class="media-object img-circle" src="<?php echo $this->config->base_url(); ?>resources/images/avatar.png" alt>
                        </a>
                        <div class="media-body">
                           <span class="media-heading">Ing. Imrich <strong>Kamarel</strong></span>
                            <small>Lorem ipsum dolor sit amet,</small>
                            <span class="badge badge-outline status"></span>
                        </div>
                       </div>
                    </li>
                </ul>
            </div>
            <div role="tabpanel" class="tab-pane" id="friends">
                <h6><strong>Friends</strong> List</h6>
                <ul>
                    <li class="online">
                      <div class="media">
                          <a class="pull-left thumb thumb-sm" href="#">
                            <img class="media-object img-circle" src="<?php echo $this->config->base_url(); ?>resources/images/avatar.png" alt>
                          </a>
                           <span class="badge bg-lightred unread">3</span>
                           <div class="media-body">
                              <span class="media-heading">Arnold <strong>Karlsberg</strong></span>
                              <small><i class="fa fa-map-marker"></i> Bratislava, Slovakia</small>
                              <span class="badge badge-outline status"></span>
                           </div>
                       </div>
                    </li>
                </ul>
            </div>
          <!--
            <div role="tabpanel" class="tab-pane" id="settings">
                <h6><strong>Chat</strong> Settings</h6>
                   <ul class="settings">
                      <li>
                        <div class="form-group">
                           <label class="col-xs-8 control-label">Show Offline Users</label>
                            <div class="col-xs-4 control-label">
                               <div class="onoffswitch greensea">
                                   <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="show-offline" checked="">
                                   <label class="onoffswitch-label" for="show-offline">
                                   <span class="onoffswitch-inner"></span>
                                   <span class="onoffswitch-switch"></span>
                                   </label>
                               </div>
                            </div>
                        </div>
                      </li>
                      <li>
                        <div class="form-group">
                           <label class="col-xs-8 control-label">Show Fullname</label>
                           <div class="col-xs-4 control-label">
                               <div class="onoffswitch greensea">
                                  <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="show-fullname">
                                 <label class="onoffswitch-label" for="show-fullname">
                                  <span class="onoffswitch-inner"></span>
                                  <span class="onoffswitch-switch"></span>
                                </label>
                                </div>
                             </div>
                         </div>
                      </li>
                      <li>
                         <div class="form-group">
                           <label class="col-xs-8 control-label">History Enable</label>
                           <div class="col-xs-4 control-label">
                              <div class="onoffswitch greensea">
                                 <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="show-history" checked="">
                                 <label class="onoffswitch-label" for="show-history">
                                 <span class="onoffswitch-inner"></span>
                                 <span class="onoffswitch-switch"></span>
                                 </label>
                             </div>
                           </div>
                           </div>
                        </li>
                        <li>
                           <div class="form-group">
                              <label class="col-xs-8 control-label">Show Locations</label>
                              <div class="col-xs-4 control-label">
                                <div class="onoffswitch greensea">
                                   <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="show-location" checked="">
                                   <label class="onoffswitch-label" for="show-location">
                                    <span class="onoffswitch-inner"></span>
                                    <span class="onoffswitch-switch"></span>
                                   </label>
                                </div>
                             </div>
                            </div>
                        </li>
                        <li>
                           <div class="form-group">
                             <label class="col-xs-8 control-label">Notifications</label>
                             <div class="col-xs-4 control-label">
                               <div class="onoffswitch greensea">
                                 <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="show-notifications">
                                <label class="onoffswitch-label" for="show-notifications">
                                <span class="onoffswitch-inner"></span>
                                <span class="onoffswitch-switch"></span>
                               </label>
                             </div>
                           </div>
                         </div>
                         </li>
                      </ul>
                    </div>
                -->
        </div>
    </div>
</aside>       