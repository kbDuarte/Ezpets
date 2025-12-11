<?php
$pendStatus = "pendente";

// Select Pedidos Pendentes
$stmt = $conn->prepare("SELECT * FROM tb_order WHERE cd_petshop = :idps AND ds_status = :pendStatus");
$stmt->bindParam(":idps", $_SESSION["idps"]);
$stmt->bindParam(":pendStatus", $pendStatus);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    ?>
    <!-- Seção de Pedidos Pendentes -->
    <div class="col-md-4">
        <div class="card h-100 card-orders-bg">
            <div class="orders container-fluid rounded" style="max-height: 100vh; overflow-y: auto">
                <h2 class="text-center pt-2 border-bottom border-dark mb-2">
                    Pedidos Pendentes
                </h2>
                <ul class="list-group" id="pending-orders">
                    <?php
                    while ($rowPending = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $stmt2 = $conn->prepare("SELECT * FROM tb_user WHERE id_user = :cd_user");
                        $stmt2->bindParam(":cd_user", $rowPending["cd_user"]);
                        $stmt2->execute();

                        if ($stmt2->rowCount() > 0) {
                            $user = $stmt2->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <li class="card-body card-orders text-white rounded d-flex flex-column my-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="card-title num-order">Pedido #<?php echo $rowPending["id_order"]; ?></h6>
                                    <h6 class="card-title">Status: <?php echo $rowPending["ds_status"]; ?></h6>
                                </div>
                                <div class="d-flex justify-content-around mb-2">
                                    <h5 class="card-text border-end pe-3">Cliente: <?php echo $user["nm_user"]; ?></h5>
                                    <h5 class="card-text">Hora do Pedido: <?php echo substr($rowPending["hr_order"], 0, 5); ?></h5>
                                </div>
                                <button class="btn btn-success accept" data-bs-toggle="modal" data-bs-target="#orderDetailsModal_<?php echo $rowPending["id_order"]; ?>">
                                    Detalhes
                                </button>

                                <!-- Modal para Detalhes do Pedido -->
                                <div class="modal fade" id="orderDetailsModal_<?php echo $rowPending["id_order"]; ?>" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="orderDetailsModalLabel">Detalhes do Pedido #<?php echo $rowPending["id_order"]; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Aqui você pode colocar o código HTML para os detalhes do pedido -->
                                                <!-- Certifique-se de ajustar os IDs dos elementos conforme necessário -->
                                                <p>Cliente: <?php echo $user["nm_user"]; ?></p>
                                                <p>Hora do Pedido: <?php echo substr($rowPending["hr_order"], 0, 5); ?></p>
                                                <!-- Adicione mais informações conforme necessário -->
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                                <!-- Adicione mais botões ou ações conforme necessário -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                    <?php
                        }
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
<?php } ?>