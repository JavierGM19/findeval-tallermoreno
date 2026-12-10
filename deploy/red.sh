#!/bin/bash
set -euo pipefail
ip netns add taller-edge
ip link add enlace-app type veth peer name enlace-web
ip link set enlace-web netns taller-edge
ip addr add 10.221.0.1/30 dev enlace-app
ip link set enlace-app up
ip link set publica netns taller-edge
ip -n taller-edge link set lo up
ip -n taller-edge addr add 10.221.0.2/30 dev enlace-web
ip -n taller-edge link set enlace-web up
ip -n taller-edge addr add 192.168.56.174/24 dev publica
ip -n taller-edge link set publica up
ip netns exec taller-edge sysctl -qw net.ipv4.ip_unprivileged_port_start=0
ip netns exec taller-edge nft -f /etc/taller/borde.nft

