<div class="tab-pane {if $smarty.get.tab == "tabls-2"}is-active{/if}" id="tabls-2">
    <div class="section">
        <div class="section__header">
            <h3 class="section__title">
                Social Links
                {include file="adminarea/includes/helpers/docs.tpl" link=$extension->getDocs()->settings['social_links']['social_links']}
            </h3>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel--collapse">
                    <div class="collapse-toggle">
                        <h6 class="top__title">Facebook</h6>
                        <label>
                            <div class="switch" data-toggle="lu-collapse" data-target="#facebookLink" aria-expanded="true">
                                <input class="switch__checkbox" name="facebook_active" type="checkbox" {if $extension->getConfig('facebook_active') == '1'}checked{/if} value="1">
                                <span class="switch__container"><span class="switch__handle"></span></span>
                            </div>
                        </label>
                    </div>
                    <div class="collapse social-email-links {if $extension->getConfig('facebook_active') == '1'}show{/if}" id="facebookLink">
                        <div class="form-group p-3x">
                            <input name="facebook" value="{$extension->getConfig('facebook')}" class="form-control" type="text" placeholder="Facebook Link">
                        </div>
                    </div>
                </div>
                <div class="panel panel--collapse">
                    <div class="collapse-toggle">
                        <h6 class="top__title">Twitter</h6>
                        <label>
                            <div class="switch" data-toggle="lu-collapse" data-target="#twitterLink" aria-expanded="true">
                                <input class="switch__checkbox" type="checkbox" name="twitter_active" {if $extension->getConfig('twitter_active') == '1'}checked{/if} value="1">
                                <span class="switch__container"><span class="switch__handle"></span></span>
                            </div>
                        </label>
                    </div>
                    <div class="collapse social-email-links {if $extension->getConfig('twitter_active') == '1'}show{/if}" id="twitterLink">
                        <div class="form-group p-3x">
                            <input name="twitter" value="{$extension->getConfig('twitter')}" class="form-control" type="text" placeholder="Twitter link">
                        </div>
                    </div>
                </div>
                <div class="panel panel--collapse">
                    <div class="collapse-toggle">
                        <h6 class="top__title">Linkedin</h6>
                        <label>
                            <div class="switch" data-toggle="lu-collapse" data-target="#linkedinLink" aria-expanded="true">
                                <input class="switch__checkbox" type="checkbox" name="linkedin_active" {if $extension->getConfig('linkedin_active') == '1'}checked{/if} value="1">
                                <span class="switch__container"><span class="switch__handle"></span></span>
                            </div>
                        </label>
                    </div>
                    <div class="collapse social-email-links {if $extension->getConfig('linkedin_active') == '1'}show{/if}" id="linkedinLink">
                        <div class="form-group p-3x">
                            <input value="{$extension->getConfig('linkedin')}" name="linkedin" class="form-control" type="text" placeholder="LinkedIn Link">
                        </div>
                    </div>
                </div>
                <div class="panel panel--collapse">
                    <div class="collapse-toggle">
                        <h6 class="top__title">Youtube</h6>
                        <label>
                            <div class="switch" data-toggle="lu-collapse" data-target="#youtubeLink" aria-expanded="true">
                                <input class="switch__checkbox" type="checkbox" name="youtube_active" {if $extension->getConfig('youtube_active') == '1'}checked{/if} value="1">
                                <span class="switch__container"><span class="switch__handle"></span></span>
                            </div>
                        </label>
                    </div>
                    <div class="collapse social-email-links {if $extension->getConfig('youtube_active') == '1'}show{/if}" id="youtubeLink">
                        <div class="form-group p-3x">
                            <input value="{$extension->getConfig('youtube')}" name="youtube" class="form-control" type="text" placeholder="YouTube Link">
                        </div>
                    </div>
                </div>
                <div class="panel panel--collapse">
                    <div class="collapse-toggle">
                        <h6 class="top__title">Instagram</h6>
                        <label>
                            <div class="switch" data-toggle="lu-collapse" data-target="#instagramLink" aria-expanded="true">
                                <input class="switch__checkbox" type="checkbox" name="instagram_active" {if $extension->getConfig('instagram_active') == '1'}checked{/if} value="1">
                                        <span class="switch__container"><span class="switch__handle"></span></span>
                            </div>
                        </label>
                    </div>
                    <div class="collapse social-email-links {if $extension->getConfig('instagram_active') == '1'}show{/if}" id="instagramLink">
                        <div class="form-group p-3x">
                            <input value="{$extension->getConfig('instagram')}" name="instagram" class="form-control" type="text" placeholder="Instagram Link">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>