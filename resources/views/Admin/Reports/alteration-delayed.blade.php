@extends('layouts.main')
@section('title', 'Alteration Delayed')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Alteration Delayed</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Article ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Trial Image</th>
                                                    <th scope="col">Voice Note</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>#0002</td>
                                                    <td>SH_001</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
                                                        </div>
                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>#0003</td>
                                                    <td>SH_001</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">

                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
                                                        </div>
                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>#0004</td>
                                                    <td>SH_001</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>20/10/2024</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <audio id="track">
                                                                <source src="https://cldup.com/qR72ozoaiQ.mp3"
                                                                    type="audio/mpeg" />
                                                            </audio>
                                                            <div id="player-container">
                                                                <div id="play-pause" class="play">Play</div>
                                                            </div>
                                                        </div>
                                                    </td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        var track = document.getElementById('track');
        var controlBtn = document.getElementById('play-pause');

        function playPause() {
            if (track.paused) {
                track.play();
                controlBtn.className = "pause";
            } else {
                track.pause();
                controlBtn.className = "play";
            }
        }
        controlBtn.addEventListener("click", playPause);
        track.addEventListener("ended", function() {
            controlBtn.className = "play";
        });
    </script>
@endsection
