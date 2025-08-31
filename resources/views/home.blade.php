<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <link href="{{ asset('css/main.css') }}" rel="stylesheet" type="text/css">
</head>
<body>

<header>
    <h1>Quiz Application</h1>
</header>

<main class="quiz-container">
    <!-- Name Entry -->
    @if(!\Illuminate\Support\Facades\Auth::user())
        <div class="card" id="start-card">
            <input type="text" id="user-name" placeholder="Enter your name">
            <button class="btn" id="start-btn">Next</button>
        </div>
    @endif

    <!-- Question Card Loaded dynamically -->

</main>
<div class="result-container">
    <!-- Result Card -->
    <div class="result" id="resultCard">
        <p>Correct Ans: <span id="correctCount">0</span></p>
        <p>Wrong Ans: <span id="wrongCount">0</span></p>
        <p>Skipped Ans: <span id="skipCount">0</span></p>

        <button class="btn" id="retake-btn">Re-take</button>
    </div>
</div>
<script>
    $(document).ready(function () {

        $("#resultCard").hide();

        const token = '{{ csrf_token() }}';

        // Start quiz
        $("#start-btn").on("click", function () {
            const userName = $('#user-name');
            if (userName.val().trim() === "") {
                alert("Please enter your name");
                return;
            }

            $.ajax({
                url: '{{ route('login') }}',
                type: 'POST',
                data: {
                    _token: token,
                    name: userName.val()
                },
                success: function (res) {
                    if (res.status !== undefined && res.status == 'success') {
                        $("#start-card").hide();
                        fetchQuestion();
                    } else if (res.status == 'error')
                        alert(res.message);
                },
                error: function (xhr) {
                    console.log(xhr);
                }
            });

        });

        @if(\Illuminate\Support\Facades\Auth::user())
        fetchQuestion();
        @endif
        // Fetch question
        function fetchQuestion() {
            $.get('{{ route('fetch.question') }}', function (res) {
                if (!res || !res.question) {
                    showResult();
                    return;
                }

                let q = res.question;
                let optionsHtml = "";
                q.answers.forEach(opt => {
                    optionsHtml += `<label><input type="radio" name="q${q.id}" value="${opt.id}"> ${opt.answer.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</label><br>`;
                });

                let cardHtml = `
      <div class="card question-card" data-qid="${q.id}">
        <p><b>Question ${res.attempted + 1}</b><br>${q.question}</p>
        <div class="options">${optionsHtml}</div>
        <div>
          <button class="btn skip-btn">Skip</button>
          <button class="btn next-btn">Next</button>
        </div>
      </div>
    `;

                $(".quiz-container").html(cardHtml); // replace instead of append
            });
        }

        function saveAnswer(element) {
            let qid = element.closest(".question-card").data("qid");
            let selected = $(`input[name=q${qid}]:checked`).val();

            $.post('{{ route('save.answer') }}', {answer: selected, qId: qid, _token: token}, function (res) {

                $(".question-card").remove();
                fetchQuestion();
            });
        }

        // Next button handler
        $(document).on("click", ".next-btn", function () {
            saveAnswer($(this));
        });

        // Skip button handler
        $(document).on("click", ".skip-btn", function () {
            saveAnswer($(this));
        });

        // Re-take button handler
        $(document).on("click", "#retake-btn", function () {
            $.get('{{ route('retake') }}', function (res) {
                if (res.status !== undefined && res.status == 'success')
                    $("#resultCard").hide();
                fetchQuestion();
            });
        });

        // Show result
        function showResult() {
            $.get('{{ route('result') }}', function (res) {
                $("#correctCount").text(res.correct);
                $("#wrongCount").text(res.wrong);
                $("#skipCount").text(res.skipped);
                $("#resultCard").show();
            });
        }
    });
</script>

</body>
</html>
