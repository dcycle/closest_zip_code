#!/bin/bash
#
# Run tests on Circle CI.
#
set -e

echo '=> Run fast tests.'
./scripts/test.sh

echo '=> Deploy a Drupal 11 environment.'
./scripts/deploy.sh 11

echo '=> Destroy the Drupal 11 environment.'
./scripts/destroy.sh

echo '=> Deploy a Drupal 12 environment.'
./scripts/deploy.sh 12

echo '=> Destroy the Drupal 12 environment.'
./scripts/destroy.sh
