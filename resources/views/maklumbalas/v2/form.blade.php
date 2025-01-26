@extends('layouts.v2.content_public')
@section('styles')
<style type="text/css">
    hr {
        padding-top: 10px;
        padding-bottom: 10px;
    }
</style>
@endsection
@section('content')
    <div class="container-fluid !tw-mt-12">
        <div class="row">
            {!!  Form::open(['url' => route('maklumbalas.store'), 'class' => 'form form-need-loading', 'id' => 'form-maklumbalas']) !!}
            <div class="col-md-8 offset-md-2">
                <input type="hidden" name="permohonan_id" value="{{ $id }}">
                <div class="card">
                <div class="card-header card-header-primary">
                    <h3 class="card-title">SOAL SELIDIK PELANGGAN PESAWAT JBPM</h3>
                    <p class="card-category font-weight-bold">Sila Penuhkan Ruangan Dibawah</p>
                </div>
                <div class="card-body">
                    <h4>Soal Selidik Perkhidmatan Pesawat Bahagian Udara</h4>
                    <p>JBPM amat mengharapkan kerjasama dan bantuan anda untuk memberi maklum balas terhadap mutu dan keberkesanan perkhidmatan yang diberikan. Penilaian ikhlas anda amat berharga untuk kami mempertingkatkan mutu perkhidmatan. Terima kasih di atas kerjasama yang diberikan. </p>
                </div>
                </div>
                <div class="card card-nav-tabs mt-5">
                <div class="card-header card-header-info">
                    <h4 class="card-title">BAHAGIAN A <br><small>Sila Tandakan Mana Yang Berkaitan</small></h4>
                </div>
                <div class="card-body"> <!-- Card BODY start -->
                    <div class="row">
                    <div class="col-md-12 pb-3">
                        <p class="h5">1. Pekerjaan</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="pekerjaan" value="Kakitangan Kerajaan" required> Kakitangan Kerajaan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="pekerjaan" value="Swasta"> Swasta
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="pekerjaan" value="Pelajar"> Pelajar
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="pekerjaan" value="Lain-lain"> Lain-lain
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">2. Tahap Pekerjaan</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tahap_pekerjaan" value="Pengurusan" required> Pengurusan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tahap_pekerjaan" value="Sokongan"> Sokongan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tahap_pekerjaan" value="Tidak Berkaitan"> Tidak Berkaitan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">3. Responden</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="responden" value="Kasualti" required> Kasualti
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="responden" value="Ahli Keluarga"> Ahli Keluarga
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="responden" value="JBPM"> JBPM
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="responden" value="Hospital"> Hospital
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="responden" value="Other"> Other:
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-inline"><input type="text" name="responden_other" value="" class="form-check"></div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">4. Jantina</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="jantina" value="Lelaki" required> Lelaki
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="jantina" value="Perempuan"> Perempuan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">5. Umur</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="umur" value="18 tahun dan kebawah" required> 18 tahun dan kebawah
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="umur" value="19 - 59 tahun"> 19 - 59 tahun
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="umur" value="60 tahun dan ke atas"> 60 tahun dan ke atas
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">6. Bangsa</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="bangsa" value="Melayu" required> Melayu
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="bangsa" value="Cina"> Cina
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="bangsa" value="India"> India
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="bangsa" value="Lain-lain"> Lain-lain
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">7. Tempat Tinggal</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tempat_tinggal" value="Bandar" required> Bandar
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tempat_tinggal" value="Luar Bandar"> Luar Bandar
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">8. Jenis Tugasan</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="jenis_tugasan" value="Kecemasan" required> Kecemasan
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="jenis_tugasan" value="Lain-lain"> Lain-lain
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                    </div>
                </div><!-- Card BODY end -->
                </div>
                <div class="card card-nav-tabs mt-5">
                <div class="card-header card-header-info">
                    <h4 class="card-title">BAHAGIAN B <br><small>Sila Tandakan Mana Yang Berkaitan</small></h4>
                </div>
                <div class="card-body"> <!-- Card BODY start -->
                    <div class="row">
                    <div class="col-md-12 pb-3">
                        <div>
                        <p class="h5">Ketepatan masa ketibaan pesawat</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="radio" name="ketepatan" value="1" required>1
                                    <span class="circle">
                                        <span class="check"></span>
                                    </span>
                                </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="ketepatan" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="ketepatan" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="ketepatan" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="ketepatan" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Taklimat keselamatan penerbangan</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="taklimat" value="1" required>1
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="taklimat" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="taklimat" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="taklimat" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="taklimat" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Hospitaliti yang diberikan oleh anak kapal dan pasukan penyelamat khas</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="hospitaliti" value="1" required>1
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="hospitaliti" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="hospitaliti" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="hospitaliti" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="hospitaliti" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Kepantasan dan ketangkasan bekerja</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="kepantasan" value="1" required>1
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="kepantasan" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="kepantasan" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="kepantasan" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="kepantasan" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Keberanian pasukan</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="keberanian" value="1" required>1
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="keberanian" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="keberanian" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="keberanian" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="keberanian" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Kondisi peralatan menyelamat yang digunakan</p>
                        </div>
                        <div class="row">
                        <div class="col-md-4 text-right"><p class="h6">Amat tidak memuaskan</p></div>
                        <div class="col-md-4 text-center">
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="peralatan" value="1" required>1
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="peralatan" id="inlineRadio2" value="2">2
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="peralatan" id="inlineRadio3" value="3"> 3
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="peralatan" id="inlineRadio3" value="4"> 4
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                            <div class="form-check form-check-radio form-check-inline disabled">
                            <label class="form-check-label">
                                <input class="form-check-input" type="radio" name="peralatan" id="inlineRadio3" value="5"> 5
                                <span class="circle">
                                    <span class="check"></span>
                                </span>
                            </label>
                            </div>
                        </div>
                        <div class="col-md-4"><p class="h6">Amat memuaskan</p></div>
                        </div><hr>
                        <div>
                        <p class="h5">Adakah anda berasa selamat apabila berada di dalam pesawat?</p>
                        </div>
                        <div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="keselamatan" value="Ya" required> Ya
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="keselamatan" id="inlineRadio2" value="Tidak"> Tidak
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div>
                            <hr>
                        <p class="h5">Cadangan Penambahbaikan Pengoperasian Udara JBPM</p>
                        </div>
                        <div> <textarea class="form-control" rows="5" name="cadangan" required></textarea> </div>
                    </div>
                </div><!-- Card BODY end -->
                </div>
                <div class="card card-nav-tabs mt-5">
                <div class="card-header card-header-info">
                    <h4 class="card-title">BAHAGIAN C <br><small>(UNTUK KAKITANGAN KPKT/JBPM)</small></h4>
                </div>
                <div class="card-body"> <!-- Card BODY start -->
                    <div class="row">
                    <div class="col-md-12 pb-3">
                        <p class="h5">1. Tempat Bertugas</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tempat_bertugas" value="KPKT" required> KPKT
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tempat_bertugas" value="Agensi di bawah KPKT"> Agensi di bawah KPKT
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="tempat_bertugas" value="JBPM"> JBPM
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                        <div class="col-md-12 pb-3">
                        <p class="h5">2. Gred</p>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="gred" value="Pengurusan Tertinggi" required> Pengurusan Tertinggi
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="gred" value="41-54"> 41-54
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="gred" value="29-40"> 29-40
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        <div class="form-check form-check-radio form-check-inline">
                            <label class="form-check-label">
                            <input class="form-check-input" type="radio" name="gred" value="28 ke bawah"> 28 ke bawah
                            <span class="circle">
                                <span class="check"></span>
                            </span>
                            </label>
                        </div>
                        </div>
                    </div>
                </div><!-- Card BODY end -->
            </div>
            <div class="text-center" style="margin-bottom: 30px;">
                <button type="submit" class="btn btn-primary">Hantar</button>
            </div>
            {{ Form::close() }}
        </div>
    </div>
@endsection
