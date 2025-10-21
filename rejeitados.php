					<div id="rejeitados" class="grupo-leads etapa6">
						<a href="#lista-etapa6" data-toggle="collapse"><h4>rejeitados</h4></a>
							<?php
								$conn = new dbConnection;
								$SQL = "SELECT lds_leads.id as 'id', nome, cidade FROM lds_leads INNER JOIN lds_clientes ON lds_clientes.id = lds_leads.cliente WHERE situacao = -1 ORDER BY etapa, previsao, nome";
								$RES = mysqli_query($conn->getLink(), $SQL);
								echo('<div id="lista-etapa6" class="collapse in">');
								if (mysqli_num_rows($RES) > 0) {
									while ($linha = mysqli_fetch_assoc($RES)) {
										$id = $linha['id'];
										$nome = $linha['nome'];
										$cidade = $linha['cidade'];
										echo('<a class="painelLead " href="./atualizar.lead.php?lead=' . $id . '">');
										echo('<div class="nomeLead">' . $nome . '</div>');
										echo('<div class="cidadeLead">' . $cidade . '</div>');
										echo('</a>');
									}
								} else {
									echo('<div class="alert alert-info">' . 'Nenhum lead rejeitado cadastrado para o período' . '</div>');
								}
								echo('</div>');
							?>
					</div>