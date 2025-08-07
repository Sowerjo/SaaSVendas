<?php
// ini_set('display_errors', 1); // Descomente para depuração em ambiente de desenvolvimento
// ini_set('display_startup_errors', 1); // Descomente para depuração em ambiente de desenvolvimento
// error_reporting(E_ALL); // Descomente para depuração em ambiente de desenvolvimento

// CORE
include('../../../_core/_includes/config.php');

// RESTRICT
restrict_estabelecimento();

// SEO
global $seo_title;
global $just_url;
$seo_subtitle = "Plano";
$seo_description = "";
$seo_keywords = "";

// HEADER
$system_header .= "";
include('../../_layout/head.php');
include('../../_layout/top.php');
include('../../_layout/sidebars.php');
include('../../_layout/modal.php');
?>

<?php
// MERCADO PAGO
global $mp_sandbox;
global $mp_public_key;
global $mp_acess_token;
global $mp_client_id;
global $mp_client_secret;
global $external_token;

// Garante que o autoload do Mercado Pago seja incluído corretamente
// O __DIR__ garante que o caminho seja relativo ao diretório atual deste script
require_once __DIR__ . '/../../../_core/_includes/functions/mercadopago/vendor/autoload.php';
MercadoPago\SDK::setAccessToken($mp_acess_token);
?>

<?php
// Globals
global $numeric_data;
global $gallery_max_files;

// Validação e escape para o voucher
$voucher = isset($_GET['voucher']) ? mysqli_real_escape_string($db_con, $_GET['voucher']) : '';
$voucher_query = mysqli_query($db_con, "SELECT * FROM vouchers WHERE codigo = '$voucher' AND status = '1' LIMIT 1");
$has_voucher = mysqli_num_rows($voucher_query);
$data_voucher = mysqli_fetch_array($voucher_query);

// Define o ID do plano, validando e escapando a entrada
$id = '';
if ($has_voucher) {
    $id = $data_voucher['rel_planos_id'];
} else {
    // Valida e escapa a entrada de $_GET['plano']
    $id_get = isset($_GET['plano']) ? mysqli_real_escape_string($db_con, $_GET['plano']) : '';
    if (!empty($id_get)) {
        $id = $id_get;
    }
}

// Verifica se $id foi definido antes de usá-lo na consulta
if (empty($id)) {
    // Lida com o caso onde nem voucher nem plano são fornecidos, ou plano é inválido
    // Pode redirecionar para uma página de erro ou listar planos novamente
    // Por enquanto, vamos apenas garantir que $hasdata seja falso se $id for inválido
    $hasdata = false;
} else {
    $eid = $_SESSION['estabelecimento']['id'];
    $edit = mysqli_query($db_con, "SELECT * FROM planos WHERE id = '$id' AND status = '1' LIMIT 1");
    $hasdata = mysqli_num_rows($edit);
    $data = mysqli_fetch_array($edit);
}

// Checar se formulário foi executado
$formdata = isset($_POST['formdata']) ? $_POST['formdata'] : false;
$checkerrors = 0;
$errormessage = [];

if ($formdata) {
    // Setar campos
    $termos_aceitos = isset($_POST['terms']) ? $_POST['terms'] : false;

    // --- Validação de Erros ---

    // Verifica se o plano ainda está ativo para contratação
    if ($data['status'] != "1") {
        $checkerrors++;
        $errormessage[] = "Este plano não está disponível para contratação.";
    }

    // Verifica se os termos foram aceitos
    // O campo 'terms' é um radio button, então verificamos se ele foi enviado e tem o valor '1'
    if (empty($termos_aceitos) || $termos_aceitos != '1') {
        $checkerrors++;
        $errormessage[] = "Você deve aceitar os termos para continuar.";
    }

    // Executar registro
    if ($checkerrors === 0) {
        if ($has_voucher) {
            // Lógica para aplicar voucher
            if (aplicar_voucher($eid, $voucher)) {
                atualiza_estabelecimento($_SESSION['estabelecimento']['id'], "offline");
                header("Location: ../index.php?msg=aplicado");
                exit();
            } else {
                header("Location: ../index.php?msg=naoaplicado");
                exit();
            }
        } else {
            // Lógica para contratar plano sem voucher

            // Obtém o email do cliente
            $eid_sessao = $_SESSION['estabelecimento']['id']; // Usar uma variável local para clareza
            $define_query = mysqli_query($db_con, "SELECT email FROM estabelecimentos WHERE id = '$eid_sessao' LIMIT 1");
            
            if ($define_query && $define_data = mysqli_fetch_array($define_query)) {
                $email_cliente = $define_data['email'];
            } else {
                // Lidar com erro ao obter email do cliente, talvez redirecionar com mensagem de erro
                header("Location: ../index.php?msg=erro&plano=".$id);
                exit();
            }

            // Cria a referência da transação
            $transaction_ref = "REF-" . $_SESSION['user']['id'] . "-" . date("dmYHis") . "-" . random_key(4);

            // Executar compra com Mercado Pago
            $assinatura_nome = $data['nome'] . " - " . $seo_title;
            $assinatura_valor = (float)$data['valor_total']; // Garante que é um float
            $assinatura_parcelas = intval($data['duracao_meses']);

            // Inicializa a preferência do Mercado Pago
            $preference = new MercadoPago\Preference();

            // Cria um item na preferência
            $payer = new MercadoPago\Payer();
            $payer->email = $email_cliente;

            $item = new MercadoPago\Item();
            $item->title = $assinatura_nome;
            $item->quantity = 1;
            $item->unit_price = $assinatura_valor;
            $preference->items = [$item]; // Use array literal for modern PHP

            $preference->external_reference = $transaction_ref;

            $success_url = get_just_url() . "/painel/plano?msg=obrigado";
            $failure_url = get_just_url() . "/painel/plano?msg=erro";
            $pending_url = get_just_url() . "/painel/plano?msg=obrigado"; // Ou o que for apropriado para pendente

            $preference->back_urls = [
                "success" => $success_url,
                "failure" => $failure_url,
                "pending" => $pending_url
            ];
            $preference->payer = $payer;

            // Define os métodos de pagamento, se houver parcelas
            if ($assinatura_parcelas > 0) {
                $preference->payment_methods = [
                    "installments" => $assinatura_parcelas
                ];
            }
            $preference->statement_descriptor = "onnpay"; // Descritor para o extrato do cliente
            $preference->notification_url = get_just_url() . "/postback.php?token=" . $external_token; // URL de notificação para o seu servidor

            try {
                $preference->save(); // Salva a preferência no Mercado Pago

                // Setar gateway
                $gateway_ref = $transaction_ref;
                $gateway_transaction = $preference->id; // ID da preferência gerado pelo Mercado Pago

                if ($mp_sandbox) {
                    $gateway_link = $preference->sandbox_init_point;
                } else {
                    $gateway_link = $preference->init_point;
                }

                // print("<pre>".print_r($preference,true)."</pre>"); // Para depuração

                if ($gateway_link) {
                    // Registrar a contratação no seu banco de dados
                    if (contratar_plano($eid_sessao, $id, $gateway_transaction, $gateway_ref, $gateway_link)) {
                        unset($_POST); // Limpa os dados do POST após o sucesso
                        header("Location: " . $gateway_link);
                        exit();
                    } else {
                        // Erro ao registrar no banco de dados
                        header("Location: ../index.php?msg=erro&plano=" . $id);
                        exit();
                    }
                } else {
                    // Erro ao obter o link de pagamento do Mercado Pago
                    header("Location: ../index.php?msg=erro&plano=" . $id);
                    exit();
                }
            } catch (\Throwable $e) {
                // Captura exceções do Mercado Pago SDK
                error_log("Mercado Pago Error: " . $e->getMessage()); // Loga o erro no servidor
                header("Location: ../index.php?msg=erro&plano=" . $id);
                exit();
            }
        }
    } else {
        // Se houver erros de validação, o formulário será renderizado novamente com as mensagens
        // As mensagens de erro são tratadas no HTML abaixo.
    }
}
?>

<div class="middle minfit bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="title-icon pull-left">
                    <i class="lni lni-star"></i>
                    <span>Plano</span>
                </div>
                <div class="bread-box pull-right">
                    <div class="bread">
                        <a href="<?php panel_url(); ?>"><i class="lni lni-home"></i></a>
                        <span>/</span>
                        <a href="<?php panel_url(); ?>/plano">Planos</a>
                        <span>/</span>
                        <a href="<?php panel_url(); ?>/plano/contratar?id=<?php echo $id; ?>&voucher=<?php echo $voucher; ?>">Plano</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="data box-white mt-16">
            <?php if ($hasdata): ?>
                <form id="the_form" class="form-default" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                            // Exibe os erros de validação se houver
                            if ($checkerrors > 0 && !empty($errormessage)) {
                                echo '<div class="alert alert-danger">';
                                echo '<h4>Houve um erro:</h4>';
                                echo '<ul>';
                                foreach ($errormessage as $msg) {
                                    echo '<li>' . htmlclean($msg) . '</li>'; // htmlclean para segurança
                                }
                                echo '</ul>';
                                echo '</div>';
                            }
                            ?>

                            <?php if (isset($_GET['msg']) && $_GET['msg'] == "erro"): ?>
                                <?php modal_alerta("Erro, tente novamente mais tarde!", "erro"); ?>
                            <?php elseif (isset($_GET['msg']) && $_GET['msg'] == "sucesso"): ?>
                                <?php modal_alerta("Editado com sucesso!", "sucesso"); ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="title-line mt-0 pd-0">
                                <i class="lni lni-question-circle"></i>
                                <span>Plano escolhido</span>
                                <div class="clear"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="plano plano-interna plano-compra">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="cover">
                                            <!-- Se a imagem de destaque for importante, descomente e garanta que imager() está funcionando -->
                                            <!--
                                            <div class="foto">
                                                <img src="<?php echo imager($data['destaque']); ?>" alt="Destaque do Plano"/>
                                            </div>
                                            -->
                                            <span class="titulo"><?php echo htmlclean($data['nome']); ?></span>
                                            <div class="desc <?php if ($has_voucher) { echo 'noborderbottom'; } ?>">
                                                <?php echo nl2br(bbzap($data['descricao'])); ?>
                                            </div>
                                            <?php if (!$has_voucher): ?>
                                                <div class="valor">
                                                    <span class="parcela"><?php echo $data['duracao_meses']; ?>x de</span>
                                                    <span class="mensal">R$ <?php echo dinheiro($data['valor_mensal'], "BR"); ?> por mês</span>
                                                    <span class="total">sem juros ou R$ <?php echo dinheiro($data['valor_total'], "BR"); ?> á vista</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="title-line mt-0 pd-0">
                                <i class="lni lni-question-circle"></i>
                                <span>Termos de <?php echo $has_voucher ? 'adesão' : 'compra'; ?></span>
                                <div class="clear"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-field-default">
                                <label>Termos de uso</label>
                                <textarea rows="6" readonly><?php echo htmlclean($data['termos']); ?></textarea>
                                <br /><br />

                                <div class="form-field-terms">
                                    <input type="hidden" name="afiliado" value="<?php echo htmlclean($_GET['afiliado'] ?? ''); ?>"/>
                                    <input type="hidden" name="formdata" value="1"/>
                                    <input type="radio" name="terms" id="terms_accept" value="1" <?php echo (isset($_POST['terms']) && $_POST['terms'] == '1') ? 'CHECKED' : ''; ?>>
                                    <label for="terms_accept">Eu aceito os termos de <?php echo $has_voucher ? 'adesão' : 'compra'; ?></label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row lowpadd">
                        <div class="col-md-6 col-sm-5 col-xs-5">
                            <div class="form-field form-field-submit">
                                <a href="<?php panel_url(); ?>/plano/listar" class="backbutton pull-left">
                                    <span><i class="lni lni-chevron-left"></i> Voltar</span>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-7 col-xs-7">
                            <!-- O input type="hidden" name="formdata" value="true"/> já está no formulário, mas é bom ter um botão de submit explícito -->
                            <div class="form-field form-field-submit">
                                <button type="submit" class="pull-right">
                                    <span><?php echo $has_voucher ? 'Aderir' : 'Contratar'; ?> <i class="lni lni-chevron-right"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <span class="nulled nulled-edit color-red">Erro, plano inválido ou não encontrado!</span>
            <?php endif; ?>
        </div>
        <!-- / Content -->
    </div>
</div>

<div class="just-ajax"></div>

<?php
// FOOTER
$system_footer .= "";
include('../../_layout/rdp.php');
include('../../_layout/footer.php');
?>

<script>
$(document).ready(function() {
    var form = $("#the_form");
    form.validate({
        focusInvalid: true,
        invalidHandler: function() {
            // Opcional: exibir uma mensagem geral se o formulário for inválido
            // alert("Existem campos obrigatórios a serem preenchidos!");
        },
        errorPlacement: function errorPlacement(error, element) {
            // Coloca a mensagem de erro após o elemento, se aplicável
            // Se for um radio button, pode ser necessário ajustar.
            // Para radio buttons, a mensagem de erro do validator geralmente aparece na lista geral de erros.
            if (element.attr("name") == "terms") {
                // Não posicionar a mensagem diretamente após o radio button para evitar duplicação visual
                // A mensagem será exibida na lista de erros geral acima do formulário
            } else {
                element.after(error);
            }
        },
        rules: {
            /* REGRAS DE VALIDAÇÃO DO FORMULÁRIO */
            terms: {
                required: true
            }
        },
        messages: {
            /* DEFINIÇÃO DAS MENSAGENS DE ERRO */
            terms: {
                required: "Você deve aceitar os termos para continuar."
            }
        }
    });
});
</script>
