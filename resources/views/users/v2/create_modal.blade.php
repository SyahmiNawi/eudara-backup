<div id="editing-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form novalidate id="user-form" action="" data-form="" class="form-need-loading" method="POST">
            <input type="hidden" id="id" class="serialize-input" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">CMS User Create</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                        <div class="row p-t-20">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">Nama</label>
                                    <div class="controls">
                                        <input type="text" id="nama" class="form-control serialize-input" name="nama">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">Nama Panggilan</label>
                                    <div class="controls">
                                        <input type="text" id="nama_panggilan" class="form-control serialize-input"  name="nama_panggilan">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group ">
                                    <label class="form-label">Email</label>
                                    <div class="controls">
                                        <input type="email" id="email" class="form-control serialize-input" name="email">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">No. Kad Pengenalan</label>
                                    <div class="controls">
                                        <input type="text" id="no_kp" class="form-control serialize-input"  name="no_kp">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">No. Badan</label>
                                    <div class="controls">
                                        <input type="text" id="no_badan" class="form-control serialize-input"  name="no_badan">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">No. Telefon</label>
                                    <div class="controls">
                                        <input type="text" id="no_phone" class="form-control serialize-input"  name="no_phone">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <label for="roles" class="form-label">Peranan</label>
                                    <select id="roles" multiple name="roles[]" class="form-control serialize-input roles-list" style="height: 100px">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="jawatan_id" class="form-label">Jawatan</label>
                                    <select id="jawatan_id" name="jawatan_id" class="form-control serialize-input">
                                        @foreach ($jawatans as $jawatan)
                                            <option value="{{$jawatan['Id']}}">{{ $jawatan['Name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="gred_id" class="form-label">Gred</label>
                                    <select id="gred_id" name="gred_id" class="form-control serialize-input">
                                        @foreach ($greds as $gred)
                                            <option value="{{$gred['Id']}}">{{ $gred['Name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="pengkalan_id" class="form-label">Pangkalan</label>
                                    <select id="pengkalan_id" name="pengkalan_id" class="form-control serialize-input">
                                        @foreach ($pengkalans as $pengkalan)
                                            <option value="{{$pengkalan['Id']}}">{{ $pengkalan['Name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="negeri_id" class="form-label">Negeri</label>
                                    <select id="negeri_id" name="negeri_id" class="form-control serialize-input">
                                        @foreach ($negeris as $negeri)
                                            <option value="{{$negeri['Id']}}">{{ $negeri['Name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="jantina" class="form-label">Jantina</label>
                                    <select id="jantina" name="jantina" class="form-control serialize-input">
                                        <option value="1">Lelaki</option>
                                        <option value="2">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="bangsa" class="form-label">Bangsa</label>
                                    <select id="bangsa" name="bangsa" class="form-control serialize-input">
                                        <option value=""></option>
                                        <option value="Melayu">Melayu</option>
                                        <option value="Cina">Cina</option>
                                        <option value="India">India</option>
                                        <option value="Lain-lain">Lain-lain</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3 remarks-sections">
                                <div class="form-group">
                                    <label class="form-label">Catatan</label>
                                    <div class="controls">
                                        <input type="text" id="remarks" class="form-control serialize-input"  name="remarks">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3 password-sections">
                                <div class="form-group">
                                    <label class="form-label">Password</label>
                                    <div class="controls">
                                        <input type="password" id="password" class="form-control serialize-input"  name="password" required data-validation-required-message="Password is Required"  autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3 password-sections">
                                <div class="form-group">
                                    <label class="form-label">Password Confirm</label>
                                    <div class="controls">
                                        <input type="password" id="password-confirm" class="form-control serialize-input"  name="password_confirmation" required data-validation-required-message="Confirmation Password is Required"  autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>

