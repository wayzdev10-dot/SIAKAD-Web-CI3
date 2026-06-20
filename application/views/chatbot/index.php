<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <?php echo $title; ?>
    </h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <!-- CHAT AREA -->
            <div id="chat-box" style=" height: 350px;overflow-y: auto; border: 1px solid
#ddd;padding: 15px; background: #f8f9fc; border-radius: 5px;">
            </div>
            <div class="input-group mt-3">

                <input type="text" id="message" class="form-control" placeholder="Tulis

pesan...">
                <div class="input-group-append">
                    <button class="btn btn-primary" id="sendBtn">
                        Kirim
                    </button>
                </div>
            </div>
            <!-- RESPONSE AREA -->
            <div class="mt-4">
                <h5>Response</h5>
                <pre id="debug-box" style=" background:black; color:lime; padding:15px;
height:300px; overflow:auto; border-radius:5px; ">Menunggu response...</pre>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function appendBubble(text, background, color) {
        const bubble = $('<div>')
            .text(text)
            .css({
                background: background,
                color: color || '#333',
                padding: '10px',
                borderRadius: '10px',
                display: 'inline-block',
                maxWidth: '80%'
            });
        $('#chat-box').append($('<div>').css('margin-bottom', '15px').append(bubble));
    }

    function sendMessage() {
        let message = $('#message').val();
        if (message.trim() == '') {
            return;
        }
        appendBubble(message, '#4e73df', 'white');
        $('#message').val('');
        $.ajax({
            url: "<?= base_url('chatbot/send'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                message: message
            },
            success: function(response) {
                $('#debug-box').text(JSON.stringify(response, null, 4));
                console.log(response);
                if (response.status && response.message) {
                    appendBubble(response.message, '#eaeaea');
                } else {
                    appendBubble('AI tidak memberikan response', '#ffcccc');
                }
                $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                $('#debug-box').text(xhr.responseText);
                appendBubble('AJAX ERROR', '#ffcccc');
            }
        });
    }
    $('#sendBtn').click(function() {
        sendMessage();
    });
    $('#message').keypress(function(e) {
        if (e.which == 13) {
            sendMessage();
        }
    });
</script>
