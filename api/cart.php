<?php


// include connecting file
include '../include/connect.php';

function get_product($country, $id)
{
    global $con;

    $stmt = $con->prepare("SELECT products.*, prices.price FROM products INNER JOIN prices ON prices.product = products.id
  WHERE prices.country = ? AND products.id = ?");
    $stmt->execute([$country, $id]);

    if ($stmt->rowCount() > 0) {
        return [$stmt->rowCount(), $stmt->fetch(PDO::FETCH_ASSOC)];
    } else {
        return [0, null];
    }
}

function create_cart($products)
{
    global $con;

    $stmt = $con->prepare("INSERT INTO carts (cart) VALUES (?)");
    $stmt->execute([serialize([$products])]);
    $new_cart_id = $con->lastInsertId();

    return ["cart_id" => $new_cart_id, "products" => [$products]];
}

function add_prod_to_cart($products, $cart_id)
{
    global $con;

    $stmt = $con->prepare("SELECT * FROM carts WHERE id = ?");
    $stmt->execute([$cart_id]);

    if ($stmt->rowCount() > 0) {
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);
        $cart_products = unserialize($cart["cart"]);

        $stmt = $con->prepare("UPDATE carts SET cart = ? WHERE id = ?");
        $stmt->execute([serialize(array_merge($cart_products, [$products])), $cart_id]);

        return ["cart_id" => $cart_id, "products" => array_merge($cart_products, [$products])];
    } else {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    header('Content-Type: application/json');

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    if ($data && $data["product"]) {
        $product_id = $data["product"];
        $country_id = $data["country"];
        $cart_id = isset($data["cart"]) ? $data["cart"] : null;
        $count = $data["count"];

        $product_data = get_product($country_id, $product_id);

        if ($product_data[0]) {

            $product = $product_data[1];

            if ($cart_id) {
                $res = add_prod_to_cart([
                    "id" => $product["id"],
                    "name" => $product["name"],
                    "count" => $count,
                ], $cart_id);
            } else {
                $res = create_cart([
                    "id" => $product["id"],
                    "name" => $product["name"],
                    "count" => $count,
                ], $count);
            }

            // var_dump($res);
            echo json_encode(["status" => true, "response" => $res, "items_count" => count($res["products"])]);
            exit();
        }
    }
}

http_response_code(404);
exit();
