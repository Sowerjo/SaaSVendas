<?php
include('../../_core/_includes/config.php');
restrict_estabelecimento();
$seo_subtitle = "Configurações";
$seo_description = "";
$seo_keywords = "";
$system_header .= "";
include('../_layout/head.php');
include('../_layout/top.php');
include('../_layout/sidebars.php');
include('../_layout/modal.php');
global $simple_url;

global $numeric_data;
$id = $_SESSION['estabelecimento']['id'];

$queryestabelecimento = mysqli_query($db_con, "SELECT * FROM estabelecimentos WHERE id = '$id' LIMIT 1");
$hasdataestabelecimento = mysqli_num_rows($queryestabelecimento);
$dataestabelecimento = mysqli_fetch_array($queryestabelecimento);

$uid = $dataestabelecimento['rel_users_id'];
$queryusuario = mysqli_query($db_con, "SELECT * FROM users WHERE id = '$uid' LIMIT 1");
$hasdatausuario = mysqli_num_rows($queryusuario);
$datausuario = mysqli_fetch_array($queryusuario);

$formdata = $_POST['formdata'];
if ($formdata) {
    $nome       = mysqli_real_escape_string($db_con, $_POST['nome']);
    $descricao  = mysqli_real_escape_string($db_con, $_POST['descricao']);
    $segmento   = mysqli_real_escape_string($db_con, $_POST['segmento']);
    $estado     = mysqli_real_escape_string($db_con, $_POST['estado']);
    $cidade     = mysqli_real_escape_string($db_con, $_POST['cidade']);
    $subdominio = subdomain(mysqli_real_escape_string($db_con, $_POST['subdominio']));
    $cor        = mysqli_real_escape_string($db_con, $_POST['cor']);
    $exibicao   = mysqli_real_escape_string($db_con, $_POST['exibicao']);
    $pedido_minimo = dinheiro(mysqli_real_escape_string($db_con, $_POST['pedido_minimo']));
    if (!$pedido_minimo) $pedido_minimo = "0.00";
    $pagamento_dinheiro = mysqli_real_escape_string($db_con, $_POST['pagamento_dinheiro']);
    $pagamento_cartao_debito = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_debito']);
    $pagamento_cartao_debito_bandeiras = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_debito_bandeiras']);
    if ($pagamento_cartao_debito == "2") $pagamento_cartao_debito_bandeiras = "";
    $pagamento_cartao_credito = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_credito']);
    $pagamento_cartao_credito_bandeiras = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_credito_bandeiras']);
    if ($pagamento_cartao_credito == "2") $pagamento_cartao_credito_bandeiras = "";
    $pagamento_cartao_alimentacao = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_alimentacao']);
    $pagamento_cartao_alimentacao_bandeiras = mysqli_real_escape_string($db_con, $_POST['pagamento_cartao_alimentacao_bandeiras']);
    if ($pagamento_cartao_alimentacao == "2") $pagamento_cartao_alimentacao_bandeiras = "";
    $pagamento_outros = mysqli_real_escape_string($db_con, $_POST['pagamento_outros']);
    $pagamento_outros_descricao = mysqli_real_escape_string($db_con, $_POST['pagamento_outros_descricao']);
    $pagamento_pix = mysqli_real_escape_string($db_con, $_POST['pagamento_pix']);
    $pagamento_pix_chave = mysqli_real_escape_string($db_con, $_POST['pagamento_pix_chave']);
    if (!$pagamento_pix_chave) $pagamento_pix_chave = "";
    $pagamento_pix_beneficiario = mysqli_real_escape_string($db_con, $_POST['pagamento_pix_beneficiario']);
    if (!$pagamento_pix_beneficiario) $pagamento_pix_beneficiario = "";
    $endereco_cep         = mysqli_real_escape_string($db_con, $_POST['endereco_cep']);
    $endereco_numero      = mysqli_real_escape_string($db_con, $_POST['endereco_numero']);
    $endereco_bairro      = mysqli_real_escape_string($db_con, $_POST['endereco_bairro']);
    $endereco_rua         = mysqli_real_escape_string($db_con, $_POST['endereco_rua']);
    $endereco_complemento = mysqli_real_escape_string($db_con, $_POST['endereco_complemento']);
    $endereco_referencia  = mysqli_real_escape_string($db_con, $_POST['endereco_referencia']);
    $horario_funcionamento= mysqli_real_escape_string($db_con, $_POST['horario_funcionamento']);
    $entrega_retirada     = mysqli_real_escape_string($db_con, $_POST['entrega_retirada']);
    $entrega_entrega      = mysqli_real_escape_string($db_con, $_POST['entrega_entrega']);
    $entrega_entrega_tipo = mysqli_real_escape_string($db_con, $_POST['entrega_entrega_tipo']);
    $entrega_entrega_valor= dinheiro(mysqli_real_escape_string($db_con, $_POST['entrega_entrega_valor']));
    if (!$entrega_entrega_valor) $entrega_entrega_valor = "0.00";
    $entrega_delivery     = mysqli_real_escape_string($db_con, $_POST['entrega_delivery']);
    $entrega_balcao       = mysqli_real_escape_string($db_con, $_POST['entrega_balcao']);
    $entrega_outros       = mysqli_real_escape_string($db_con, $_POST['entrega_outros']);
    $entrega_outros_nome  = mysqli_real_escape_string($db_con, $_POST['entrega_nome_outros']);
    $contato_whatsapp     = mysqli_real_escape_string($db_con, $_POST['contato_whatsapp']);
    $contato_email        = mysqli_real_escape_string($db_con, $_POST['contato_email']);
    $contato_instagram    = mysqli_real_escape_string($db_con, $_POST['contato_instagram']);
    $contato_facebook     = mysqli_real_escape_string($db_con, $_POST['contato_facebook']);
    $contato_youtube      = mysqli_real_escape_string($db_con, $_POST['contato_youtube']);
    $html                 = mysqli_real_escape_string($db_con, $_POST['html']);
    $estatisticas_analytics = mysqli_real_escape_string($db_con, $_POST['estatisticas_analytics']);
    $estatisticas_pixel     = mysqli_real_escape_string($db_con, $_POST['estatisticas_pixel']);
    $responsavel_nome        = mysqli_real_escape_string($db_con, $_POST['responsavel_nome']);
    $responsavel_nascimento  = mysqli_real_escape_string($db_con, $_POST['responsavel_nascimento']);
    $responsavel_documento_tipo = mysqli_real_escape_string($db_con, $_POST['responsavel_documento_tipo']);
    $responsavel_documento     = clean_str(mysqli_real_escape_string($db_con, $_POST['responsavel_documento']));
    $email = mysqli_real_escape_string($db_con, $_POST['email']);
    $pass  = mysqli_real_escape_string($db_con, $_POST['pass']);
    $repass= mysqli_real_escape_string($db_con, $_POST['repass']);
    $status_force = data_info("estabelecimentos",$id,"status_force");
    $excluded     = data_info("estabelecimentos",$id,"excluded");

    $checkerrors = 0;
    $errormessage = [];

    if (!$nome) { $checkerrors++; $errormessage[] = "O nome não pode ser nulo"; }
    if (!$descricao) { $checkerrors++; $errormessage[] = "A descrição não pode ser nula"; }
    $res = mysqli_query($db_con,"SELECT 1 FROM segmentos WHERE id='$segmento'");
    if (!mysqli_num_rows($res)) { $checkerrors++; $errormessage[]="O Segmento não é valido."; }
    $res = mysqli_query($db_con,"SELECT 1 FROM estados WHERE id='$estado'");
    if (!mysqli_num_rows($res)) { $checkerrors++; $errormessage[]="Selecione um estado."; }
    $res = mysqli_query($db_con,"SELECT 1 FROM cidades WHERE id='$cidade'");
    if (!mysqli_num_rows($res)) { $checkerrors++; $errormessage[]="Selecione uma cidade."; }
    if (data_info("estabelecimentos",$id,"subdominio")!=$subdominio) {
        $has=0;
        foreach([
            "SELECT 1 FROM subdominios WHERE subdominio='$subdominio'",
            "SELECT 1 FROM cidades WHERE subdominio='$subdominio'",
            "SELECT 1 FROM estabelecimentos WHERE subdominio='$subdominio'"
        ] as $q) {
            if (mysqli_num_rows(mysqli_query($db_con,$q))) $has++;
        }
        if ($has) { $checkerrors++; $errormessage[]="O subdominio não é valido ou já está registrado."; }
    }
    if (isset($_FILES['perfil']) && $_FILES['perfil']['name']) {
        $up=upload_image($id,$_FILES['perfil']);
        if ($up['status']=="1"){ $perfil=$up['url']; $_SESSION['estabelecimento']['perfil']=$up['url']; }
        else { $checkerrors++; foreach($up['errors'] as $e) $errormessage[]=$e; }
    }
    if (isset($_FILES['capa']) && $_FILES['capa']['name']) {
        $up=upload_image($id,$_FILES['capa']);
        if ($up['status']=="1"){ $capa=$up['url']; }
        else { $checkerrors++; foreach($up['errors'] as $e) $errormessage[]=$e; }
    }
    if (!$cor) { $checkerrors++; $errormessage[]="A cor não pode ser nula"; }
    if ($pagamento_pix=="1" && !$pagamento_pix_chave) {
        $checkerrors++; $errormessage[]="Você deve informar uma chave pix.";
    }
    if ($pagamento_pix=="1" && !$pagamento_pix_beneficiario) {
        $checkerrors++; $errormessage[]="Você deve informar nome e sobrenome da conta pix.";
    }
    if ($pagamento_cartao_debito=="1" && !$pagamento_cartao_debito_bandeiras) {
        $checkerrors++; $errormessage[]="Você deve especificar as bandeiras de cartões de débito aceitas.";
    }
    if ($pagamento_cartao_credito=="1" && !$pagamento_cartao_credito_bandeiras) {
        $checkerrors++; $errormessage[]="Você deve especificar as bandeiras de cartões de crédito aceitas.";
    }
    if ($pagamento_cartao_alimentacao=="1" && !$pagamento_cartao_alimentacao_bandeiras) {
        $checkerrors++; $errormessage[]="Você deve especificar as bandeiras do ticket alimentação aceitas.";
    }
    if ($pagamento_outros=="1" && !$pagamento_outros_descricao) {
        $checkerrors++; $errormessage[]="Você deve especificar as outras formas de pagamento aceitas.";
    }
    if ($entrega_retirada=="2" && $entrega_entrega=="2") {
        $checkerrors++; $errormessage[]="Você deve fazer ou entrega ou retirada.";
    }
    if (!$responsavel_nome)      { $checkerrors++; $errormessage[]="O nome do responsável não pode ser nulo"; }
    if (!$responsavel_nascimento){ $checkerrors++; $errormessage[]="A data de nascimento do responsável não pode ser nula"; }
    if (!$responsavel_documento_tipo){ $checkerrors++; $errormessage[]="O tipo de documento do responsável não pode ser nulo"; }
    if (!$responsavel_documento) { $checkerrors++; $errormessage[]="O documento do responsável não pode ser nulo"; }
    if (data_info("users",$uid,"email")!=$email) {
        $res=mysqli_query($db_con,"SELECT 1 FROM users WHERE email='$email'");
        if (mysqli_num_rows($res)) { $checkerrors++; $errormessage[]="O e-mail já está registrado."; }
    }
    if ($pass!=$repass) { $checkerrors++; $errormessage[]="As senhas não coincidem."; }

    if (!$checkerrors) {
        if (edit_estabelecimento(
            $id,$nome,$descricao,$segmento,$estado,$cidade,$subdominio,
            isset($perfil) ? $perfil : $dataestabelecimento['perfil'],
            isset($capa) ? $capa : $dataestabelecimento['capa'],
            $cor,$exibicao,$pedido_minimo,$pagamento_dinheiro,
            $pagamento_cartao_debito,$pagamento_cartao_debito_bandeiras,
            $pagamento_cartao_credito,$pagamento_cartao_credito_bandeiras,
            $pagamento_cartao_alimentacao,$pagamento_cartao_alimentacao_bandeiras,
            $pagamento_outros,$pagamento_outros_descricao,$pagamento_pix,
            $pagamento_pix_chave,$pagamento_pix_beneficiario,
            $endereco_cep,$endereco_numero,$endereco_bairro,$endereco_rua,
            $endereco_complemento,$endereco_referencia,$horario_funcionamento,
            $entrega_retirada,$entrega_entrega,$entrega_entrega_tipo,
            $entrega_entrega_valor,$entrega_delivery,$entrega_balcao,
            $entrega_outros,$entrega_outros_nome,$contato_whatsapp,
            $contato_email,$contato_instagram,$contato_facebook,
            $contato_youtube,$estatisticas_analytics,$estatisticas_pixel,
            $html,$responsavel_nome,$responsavel_nascimento,
            $responsavel_documento_tipo,$responsavel_documento,
            $email,$pass,$status_force,$excluded
        )) {
            $_SESSION['estabelecimento']['nome']=$nome;
            header("Location: index.php?msg=sucesso&id=".$id);
            exit;
        } else {
            header("Location: index.php?msg=erro&id=".$id);
            exit;
        }
    }
}
?>
<div class="middle minfit bg-gray">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="title-icon pull-left"><i class="lni lni-cog"></i><span>Configurações</span></div>
        <div class="bread-box pull-right">
          <div class="bread">
            <a href="<?php panel_url(); ?>"><i class="lni lni-home"></i></a><span>/</span>
            <a href="<?php panel_url(); ?>/configuracoes/">Configurações</a>
          </div>
        </div>
      </div>
    </div>
    <div class="data box-white mt-16">
      <?php if($hasdataestabelecimento){ ?>
      <form id="the_form" class="form-wizard" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="formdata" value="1">
        <div class="row">
          <div class="col-md-12">
            <?php if(isset($checkerrors) && $checkerrors){ list_errors(); } ?>
            <?php if(isset($_GET['msg']) && $_GET['msg']=="erro"){ modal_alerta("Erro, tente novamente!","erro"); } ?>
            <?php if(isset($_GET['msg']) && $_GET['msg']=="sucesso"){ modal_alerta("Dados alterados com sucesso!","sucesso"); } ?>
          </div>
        </div>
        <div id="wizard-estabelecimento">
          <h3>Geral</h3>
          <section>
            <div class="row"><div class="col-md-12">
              <div class="title-line mt-0 pd-0"><i class="lni lni-question-circle"></i><span>Dados gerais</span><div class="clear"></div></div>
            </div></div>
            <div class="row"><div class="col-md-12">
              <div class="form-field-default">
                <label>Nome:</label>
                <input type="text" name="nome" placeholder="Nome do seu estabelecimento" value="<?php echo htmlspecialchars($dataestabelecimento['nome'], ENT_QUOTES, 'UTF-8'); ?>">
              </div>
            </div></div>
            <div class="row"><div class="col-md-12">
              <div class="form-field-default">
                <label>Descrição:</label>
                <textarea rows="6" name="descricao" placeholder="Descrição do seu estabelecimento"><?php echo htmlspecialchars($dataestabelecimento['descricao'], ENT_QUOTES, 'UTF-8'); ?></textarea>
              </div>
            </div></div>
            <div class="row">
              <div class="col-md-4"><div class="form-field-default">
                <label>Segmento:</label>
                <div class="fake-select"><i class="lni lni-chevron-down"></i>
                  <select id="input-segmento" name="segmento">
                    <option value="">Segmento</option>
                    <?php 
                    $q=mysqli_query($db_con,"SELECT * FROM segmentos ORDER BY nome ASC"); 
                    if($q) {
                        while($r=mysqli_fetch_array($q)){ ?>
                          <option value="<?php echo $r['id'];?>" <?php if($dataestabelecimento['segmento']==$r['id'])echo"selected";?>><?php echo htmlspecialchars($r['nome'], ENT_QUOTES, 'UTF-8');?></option>
                        <?php }
                    }
                    ?>
                  </select><div class="clear"></div>
                </div>
              </div></div>
              <div class="col-md-4"><div class="form-field-default">
                <label>Estado:</label>
                <div class="fake-select"><i class="lni lni-chevron-down"></i>
                  <select id="input-estado" name="estado">
                    <option value="">Estado</option>
                    <?php 
                    $q=mysqli_query($db_con,"SELECT * FROM estados ORDER BY nome ASC"); 
                    if($q) {
                        while($r=mysqli_fetch_array($q)){ ?>
                          <option value="<?php echo $r['id'];?>" <?php if($dataestabelecimento['estado']==$r['id'])echo"selected";?>><?php echo htmlspecialchars($r['nome'], ENT_QUOTES, 'UTF-8');?></option>
                        <?php }
                    }
                    ?>
                  </select><div class="clear"></div>
                </div>
              </div></div>
              <div class="col-md-4"><div class="form-field-default">
                <label>Cidade:</label>
                <div class="fake-select"><i class="lni lni-chevron-down"></i>
                  <select id="input-cidade" name="cidade">
                    <option value="">Cidade</option>
                  </select><div class="clear"></div>
                </div>
              </div></div>
            </div>
            <div class="row"><div class="col-md-12">
              <div class="form-field-default">
                <label>URL:</label>
                <span class="form-tip">A URL que seus clientes usarão...</span>
                <div class="row lowpadd">
                  <div class="col-md-3 col-xs-6 col-sm-6">
                    <input class="subdomain" type="text" name="subdominio" placeholder="estabelecimento" value="<?php echo subdomain(htmlspecialchars($dataestabelecimento['subdominio'], ENT_QUOTES, 'UTF-8')); ?>">
                  </div>
                  <div class="col-md-9 col-xs-6 col-sm-6">
                    <input type="text" id="input-nome" name="url" value=".<?php echo htmlspecialchars($simple_url, ENT_QUOTES, 'UTF-8');?>" disabled>
                  </div>
                </div>
              </div>
            </div></div>
          </section>
          <!-- ... restante das seções Aparência, Pagamento, Entrega, Contato, Usuário sem alterações ... -->
        </div>
      </form>
      <?php } else { ?>
        <span class="nulled nulled-edit color-red">Erro, inválido ou não encontrado!</span>
      <?php } ?>
    </div>
  </div>
</div>
<?php
$system_footer .= "";
include('../_layout/rdp.php');
include('../_layout/footer.php');
?>
<script src="<?php just_url(); ?>/_core/_cdn/cep/cep.js"></script>
<script>
$(function(){
  // Verificar se jQuery está carregado
  if (typeof jQuery === 'undefined') {
    console.error('jQuery não está carregado!');
    return;
  }

  function exibe_cidades(sel){
    var est = $('#input-estado').val();
    console.log('Estado selecionado:', est);
    
    if (!est) {
      $('#input-cidade').html('<option value="">Cidade</option>');
      return;
    }
    
    $('#input-cidade').html('<option value="">-- Carregando cidades --</option>');
    var url = '<?php just_url(); ?>/_core/_ajax/cidades.php?estado=' + encodeURIComponent(est);
    if(sel) url += '&cidade=' + encodeURIComponent(sel);
    
    console.log('URL da requisição:', url);
    
    $.ajax({
      url: url,
      type: 'GET',
      timeout: 10000,
      success: function(data) {
        console.log('Dados recebidos:', data);
        $('#input-cidade').html(data);
      },
      error: function(xhr, status, error) {
        console.error('Erro na requisição AJAX:', status, error);
        $('#input-cidade').html('<option value="">Erro ao carregar cidades</option>');
      }
    });
  }
  
  $('#input-estado').on('change', function(){
    console.log('Estado mudou para:', $(this).val());
    exibe_cidades();
  });
  
  <?php if(isset($dataestabelecimento['estado']) && $dataestabelecimento['estado']){ ?>
    // Carregar cidades na inicialização se há um estado selecionado
    console.log('Carregando cidades na inicialização...');
    setTimeout(function(){
      exibe_cidades(<?php echo json_encode($dataestabelecimento['cidade']); ?>);
    }, 100);
  <?php } ?>
});
</script>
