            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-wrapper form-style-two pt-30">
                        <h4 class="contact-title pb-10"><i class="lni lni-envelope"></i> Leave <span>A Message.</span></h4>

                            <form id="contact-form" method="post" action="<?=base_url('contact-us/submit')?>">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-input mt-25">
                                        <label>Name</label>
                                        <div class="input-items default">
                                            <input type="text" name="name" placeholder="">
                                            <i class="lni lni-user"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <div class="col-md-4">
                                    <div class="form-input mt-25">
                                        <label>Phone</label>
                                        <div class="input-items default">
                                            <input type="number" name="phone" placeholder="">
                                            <i class="lni lni-phone"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <div class="col-md-4">
                                    <div class="form-input mt-25">
                                        <label>Email</label>
                                        <div class="input-items default">
                                            <input type="email" name="email" placeholder="">
                                            <i class="lni lni-envelope"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <div class="col-md-12">
                                    <div class="form-input mt-25">
                                        <label>Message</label>
                                        <div class="input-items default">
                                            <textarea name="massage" placeholder=""></textarea>
                                            <i class="lni lni-pencil-alt"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <p class="form-message"></p>
                                <div class="col-md-12">
                                    <div class="form-input light-rounded-buttons mt-30">
                                        <button class="main-btn light-rounded-two">Send Message</button>
                                    </div>
                                    <!-- form input -->
                                </div>
                            </div>
                        </form>
                    </div> <!-- contact wrapper form -->
                </div>
            </div>